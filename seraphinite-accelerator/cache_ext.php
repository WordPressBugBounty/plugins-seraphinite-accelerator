<?php

namespace seraph_accel;

if( !defined( 'ABSPATH' ) )
	exit;

spl_autoload_register(
	function( $class )
	{
		if( strpos( $class, 'seraph_accel\\CloudFlareHooksEx' ) === 0 )
			@include_once( __DIR__ . '/cache_ext_CloudFlareHooksEx.php' );
	}
);

function _CacheExt_SockDoRequest( $addr, $method, $url, $headers = null, $port = null, $scheme = 'http' )
{

	$urlComps = Net::UrlParse( $url );
	if( !$urlComps )
		return( Gen::E_INVALIDARG );

	if( $scheme !== null )
		$urlComps[ 'scheme' ] = $scheme;
	$urlComps[ 'host' ] = $addr;

	if( $port !== null )
		$urlComps[ 'port' ] = $port;
	else
		unset( $urlComps[ 'port' ] );

	return( Wp::RemoteRequest( $method, Net::UrlDeParse( $urlComps, 0, array( PHP_URL_USER, PHP_URL_PASS, PHP_URL_QUERY, PHP_URL_FRAGMENT ) ), array( 'headers' => $headers, 'sslverify' => false ) ) );
}

const CACHEEXT_GETRESPONSERESSTRING_BODY_MAXLEN = 2000;
const CACHEEXT_GETRESPONSERESSTRING_DATASEND_MAXLEN = 1000;

function _CacheExt_GetResponseResString( $requestRes, $body = CACHEEXT_GETRESPONSERESSTRING_BODY_MAXLEN, $dataSend = CACHEEXT_GETRESPONSERESSTRING_DATASEND_MAXLEN )
{
	if( is_int( $requestRes ) )
		return( 'Error code: ' . $requestRes );

	if( is_wp_error( $requestRes ) )
	{
		$prefix = '';
		if( $requestRes -> get_error_data( 'url' ) )
			$prefix = 'HTTP ' . ( string )$requestRes -> get_error_data( 'method' ) . ' ' . $requestRes -> get_error_data( 'url' ) . ': ';
		return( $prefix . 'Error: ' . $requestRes -> get_error_message() );
	}

	$aHdrSent = ( array )($requestRes[ 'headers_sent' ]??null);
	if( isset( $aHdrSent[ 'Authorization' ] ) )
		$aHdrSent[ 'Authorization' ] = '***';
	if( isset( $aHdrSent[ 'X-Auth-Key' ] ) )
		$aHdrSent[ 'X-Auth-Key' ] = '***';

	return( 'HTTP ' . ( isset( $requestRes[ 'method' ] ) ? ( $requestRes[ 'method' ] . ' ' ) : '' ) . wp_remote_retrieve_response_code( $requestRes ) . ' ' . ( string )($requestRes[ 'url' ]??null) . ', sent headers: ' . @json_encode( $aHdrSent ) . ( $dataSend && isset( $requestRes[ 'data_sent' ] ) ? ( ', sent data: ' . substr( $requestRes[ 'data_sent' ], 0, is_int( $dataSend ) ? $dataSend : null ) ) : '' ) . ', response headers: ' . @json_encode( ( array )Net::GetHeadersFromWpRemoteGet( $requestRes ) ) . ( $body ? ( ', response body: ' . substr( wp_remote_retrieve_body( $requestRes ), 0, is_int( $body ) ? $body : null ) ) : '' ) );
}

function _CacheExt_Nginx_GetUrlKey( $url, $method = 'GET' )
{
	$urlComps = Net::UrlParse( $url );
	return( md5( Gen::GetArrField( $urlComps, array( 'scheme' ), '' ) . $method . Gen::GetArrField( $urlComps, array( 'host' ), '' ) . Gen::GetArrField( $urlComps, array( 'path' ), '' ) ) );
}

function _CacheExt_Nginx_GetCacheFiles( $keys, $dir, $levels = '1:2' )
{
	$caches = array();
	$levels = explode( ':', $levels );
	foreach( ( array )$keys as $key )
	{
		$path = array();
		$path[] = $dir;
		$offset = 0;

		foreach( $levels as $l )
		{
			$offset = $offset + $l;
			$path[] = substr( $key, 0 - $offset, $l );
		}

		$path[] = $key;
		$caches[] = join( '/', $path );
	}

	return( $caches );
}

function _CacheExt_Nginx_ClearAll( $dir )
{
	Gen::DelDir( $dir, false );
}

function CacheExt_ClearOnExtRequest( $url = null )
{
	$sett = Plugin::SettGet();
	$aSrv = $_SERVER;

	if( isset( $aSrv[ 'HTTP_X_LSCACHE' ] ) || @preg_match( '@litespeed@i', ($aSrv[ 'SERVER_SOFTWARE' ]??'') ) )
	{
		$logInfo = '';
		if( !headers_sent() )
		{
			$hdr = 'X-LiteSpeed-Purge: public,';

				$hdr .= '*';

			if( is_string( $hdr ) )
			{

				header( $hdr );
				$logInfo .= 'Executed, sent \'' . $hdr . '\' header';
			}
		}
		else
			$logInfo .= 'Skipped, headers already sent';

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'LiteSpeed: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}
}

function CacheExt_Clear( $url = null )
{
	$sett = Plugin::SettGet();
	$hostname = gethostname();
	$aSrv = $_SERVER;

	CacheExt_Clear_CopyHdrs( $aSrv );

	if( IsBatCacheRtm() )
	{
		if( BatCache_Clear( $url ) )
		{
			if( $url )
				$logInfo = 'URL \'' . $url . '\' purged';
			else
				$logInfo = 'Purged all';
		}
		else
			$logInfo = 'Invalid state';

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'BatCache: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( defined( 'O2SWITCH_VARNISH_PURGE_KEY' ) ) )
	{
		$requestRes = Gen::E_INVALIDARG;
		if( $url )
		{
            if( $urlComps = Net::UrlParse( $url ) )
			{
				$urlComps[ 'scheme' ] = 'https';
				$urlPurge = Net::UrlDeParse( $urlComps, 0, array( PHP_URL_QUERY, PHP_URL_FRAGMENT ) );
				if( isset( $urlComps[ 'query' ] ) )
					$requestRes = _CacheExt_SockDoRequest( $aSrv[ 'SERVER_ADDR' ], 'PURGE', $urlPurge, array( 'X-Purge-Regex' => '.*', 'X-VC-Purge-Key' => Gen::Constant( 'O2SWITCH_VARNISH_PURGE_KEY' ) ) );
				else
					$requestRes = _CacheExt_SockDoRequest( $aSrv[ 'SERVER_ADDR' ], 'PURGE', $urlPurge, array( 'X-Purge-Method' => 'default', 'X-VC-Purge-Key' => Gen::Constant( 'O2SWITCH_VARNISH_PURGE_KEY' ) ) );
			}
		}
		else
			$requestRes = _CacheExt_SockDoRequest( $aSrv[ 'SERVER_ADDR' ], 'PURGE', Wp::GetSiteRootUrl(), array( 'X-Purge-Regex' => '.*', 'X-VC-Purge-Key' => Gen::Constant( 'O2SWITCH_VARNISH_PURGE_KEY' ) ) );

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'O2Switch: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( $method = trim( Gen::GetArrField( $sett, array( 'cache', 'nginx', 'method' ), '' ) ) )
	{
		if( $method == 'get_purge' )
		{
			$logInfo = '';

			if( $url )
			{
				$urlRequest = Gen::SetLastSlash( Gen::GetArrField( $sett, array( 'cache', 'nginx', 'url' ), '' ), false );
				if( !$urlRequest )
					$urlRequest = Net::UrlDeParse( Net::UrlParse( Wp::GetSiteRootUrl() ), 0, array( PHP_URL_PATH, PHP_URL_QUERY, PHP_URL_FRAGMENT ) ) . '/purge';

				if( $urlComps = Net::UrlParse( $url ) )
				{
					$urlRequest .= Net::UrlDeParse( $urlComps, 0, array( PHP_URL_SCHEME, PHP_URL_USER, PHP_URL_PASS, PHP_URL_HOST, PHP_URL_PORT, PHP_URL_FRAGMENT ) );
					$requestRes = Wp::RemoteGet( $urlRequest, array( 'timeout' => 5, 'sslverify' => false, 'redirection' => 5 ) );
				}
				else
					$requestRes = Gen::E_INVALIDARG;

				$logInfo = _CacheExt_GetResponseResString( $requestRes );
			}
			else if( $urlRequestAll = Gen::GetArrField( $sett, array( 'cache', 'nginx', 'urlAll' ), '' ) )
			{
				$requestRes = Wp::RemoteGet( $urlRequestAll, array( 'timeout' => 5, 'sslverify' => false, 'redirection' => 5 ) );
				$logInfo = _CacheExt_GetResponseResString( $requestRes );
			}
			else if( $dir = trim( Gen::GetArrField( $sett, array( 'cache', 'nginx', 'fastCgiDir' ), '' ) ) )
			{
				_CacheExt_Nginx_ClearAll( $dir );
				$logInfo = 'Directory \'' . $dir . '\' cleared';
			}

			if( $requestRes !== null && ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
				LogWrite( 'Nginx: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
		}
		else if( $method == 'direct' )
		{
			if( $dir = trim( Gen::GetArrField( $sett, array( 'cache', 'nginx', 'fastCgiDir' ), '' ) ) )
			{
				$logInfo = '';

				if( $url )
				{
					foreach( _CacheExt_Nginx_GetCacheFiles( _CacheExt_Nginx_GetUrlKey( $url ), $dir, Gen::GetArrField( $sett, array( 'cache', 'nginx', 'fastCgiLevels' ), '' ) ) as $cache )
					{
						if( !@is_file( $cache ) )
							continue;

						@unlink( $cache );

						if( $logInfo )
							$logInfo .= ', ';
						$logInfo .= '\'' . $cache . '\'';
					}

					$logInfo = 'File(s) for URL \'' . $url . '\' deleted: ' . $logInfo;
				}
				else
				{
					_CacheExt_Nginx_ClearAll( $dir );
					$logInfo = 'Directory \'' . $dir . '\' cleared';
				}

				if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
					LogWrite( 'Nginx: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
			}
		}
		else if( $method == '3rdp' )
		{

			if( Gen::DoesFuncExist( '\\NginxChampuru::get_instance' ) && Gen::DoesFuncExist( '\\NginxChampuru::get_cache_dir' ) && Gen::DoesFuncExist( '\\NginxChampuru::get_cache_key' ) && Gen::DoesFuncExist( '\\NginxChampuru::get_cache' ) )
			{
				$logInfo = '';

				if( $instance = \NginxChampuru::get_instance() )
				{
					if( $url )
					{
						add_filter( 'nginxchampuru_get_reverse_proxy_key', 'seraph_accel\\_CacheExt_Nginx_GetUrlKey', 99999 );

						foreach( ( array )$instance -> get_cache( $instance -> get_cache_key( $url ), $url ) as $cache )
						{
							if( !@is_file( $cache ) )
								continue;

							@unlink( $cache );

							if( $logInfo )
								$logInfo .= ', ';
							$logInfo .= '\'' . $cache . '\'';
						}

						$logInfo = 'NginxChampuru: File(s) for URL \'' . $url . '\' deleted: ' . $logInfo;
					}
					else if( $dir = $instance -> get_cache_dir() )
					{
						_CacheExt_Nginx_ClearAll( $dir );
						$logInfo = 'NginxChampuru: Directory \'' . $dir . '\' cleared';
					}
					else
						$logInfo = 'NginxChampuru: void';
				}
				else
					$logInfo = 'NginxChampuru: no instance';

				if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
					LogWrite( 'Nginx: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
			}

			else if( Gen::DoesFuncExist( '\\NginxCache::purge_zone_once' ) )
			{

				$logInfo = '';

				if( $dir = trim( get_option( 'nginx_cache_path' ) ) )
				{
					if( $url )
					{
						foreach( _CacheExt_Nginx_GetCacheFiles( _CacheExt_Nginx_GetUrlKey( $url ), $dir ) as $cache )
						{
							if( !@is_file( $cache ) )
								continue;

							@unlink( $cache );

							if( $logInfo )
								$logInfo .= ', ';
							$logInfo .= '\'' . $cache . '\'';
						}

						$logInfo = 'NginxCache: File(s) for URL \'' . $url . '\' deleted: ' . $logInfo;
					}
					else
					{
						_CacheExt_Nginx_ClearAll( $dir );
						$logInfo = 'NginxCache: Directory \'' . $dir . '\' cleared';
					}
				}
				else
					$logInfo = 'NginxCache: no dir';

				if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
					LogWrite( 'Nginx: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
			}

			else if( Gen::DoesFuncExist( '\\Purger::purge_all' ) && Gen::DoesFuncExist( '\\Purger::purge_url' ) )
			{
				$logInfo = '';

				global $nginx_purger;
				if( $nginx_purger )
				{
					if( $url )
					{
						$nginx_purger -> purge_url( $url );
						$logInfo = 'Purger: URL \'' . $url . '\' purged';
					}
					else
					{
						$nginx_purger -> purge_all();

						$logInfo = 'Purger: Purged all';
					}
				}
				else
					$logInfo = 'Purger: no instance';

				if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
					LogWrite( 'Nginx: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
			}
		}
	}

	if( Gen::DoesFuncExist( '\\WPNCEasyWP\\Http\\Varnish\\VarnishCache::boot' ) )
	{
		$logInfo = '';

		if( $varnish = \WPNCEasyWP\Http\Varnish\VarnishCache::boot() )
		{

			    $varnish -> clearAll();
			$logInfo = 'Varnish cache cleared';
		}

		wp_cache_flush();

		if( $logInfo )
			$logInfo .= ', ';
		$logInfo .= 'WP cache flushed';

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'EasyWP: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( @preg_match( '@^dp-.+@', $hostname ) ) )
	{
		$requestRes = Gen::E_INVALIDARG;
		if( $url )
		{
            if( $urlComps = Net::UrlParse( $url ) )
			{
				$urlComps[ 'scheme' ] = 'https';
				$urlPurge = Net::UrlDeParse( $urlComps, 0, array( PHP_URL_QUERY, PHP_URL_FRAGMENT ) );
				if( isset( $urlComps[ 'query' ] ) )
					$requestRes = _CacheExt_SockDoRequest( $aSrv[ 'SERVER_ADDR' ], 'PURGE', $urlPurge . '.*', array( 'x-purge-method' => 'regex' ) );
				else
					$requestRes = _CacheExt_SockDoRequest( $aSrv[ 'SERVER_ADDR' ], 'PURGE', $urlPurge, array( 'x-purge-method' => 'default' ) );
			}
		}
		else
			$requestRes = _CacheExt_SockDoRequest( $aSrv[ 'SERVER_ADDR' ], 'PURGE', Wp::GetSiteRootUrl( '.*' ), array( 'x-purge-method' => 'regex' ) );

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'DreamHost: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}

	global $wpaas_cache_class;

	if( ( Gen::DoesFuncExist( '\\WPaaS\\Cache_V2::ban' ) && $wpaas_cache_class ) )
	{

		$logInfo = '';

		if( $url )
		{
			if( method_exists( $wpaas_cache_class, 'purge' ) )
				$wpaas_cache_class -> purge( array( $url ) );
			if( method_exists( $wpaas_cache_class, 'flush_cdn' ) )
				$wpaas_cache_class -> flush_cdn();

			$logInfo = 'URL \'' . $url . '\' purged';
		}
		else
		{
			if( method_exists( $wpaas_cache_class, 'ban' ) )
				$wpaas_cache_class -> ban();
			if( method_exists( $wpaas_cache_class, 'flush_transients' ) )
				$wpaas_cache_class -> flush_transients();

			if( method_exists( $wpaas_cache_class, 'flush_ob' ) )
				$wpaas_cache_class -> flush_ob();
			if( method_exists( $wpaas_cache_class, 'flush_object_cache' ) )
				$wpaas_cache_class -> flush_object_cache();

			$logInfo = 'Purged all';
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'WPAAS: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}
	else

	if( Gen::DoesFuncExist( '\\WPaaS\\Plugin::vip' ) )
	{

		$urlPurge = $url;
		if( !$urlPurge )
			$urlPurge = Wp::GetSiteRootUrl();
		$urlPurge = preg_replace( '@^https://@', 'http://', $urlPurge );

		update_option( 'gd_system_last_cache_flush', time() );
		$requestRes = _CacheExt_SockDoRequest( \WPaaS\Plugin::vip(), 'BAN', $urlPurge );

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'GoDaddy: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( defined( 'KINSTAMU_VERSION' ) ) )
	{
		$requestRes = Gen::E_INVALIDARG;

		if( $url )
		{
            if( $urlComps = Net::UrlParse( $url ) )
				$requestRes = Net::RemoteRequest( 'POST', 'https://localhost/kinsta-clear-cache/v2/immediate', array( 'sslverify' => false, 'timeout' => Gen::Constant( 'KINSTAMU_CACHE_PURGE_TIMEOUT', 5 ), 'body' => Net::UrlBuildQuery( array( 'single|custom|0' => ltrim( Net::UrlDeParse( $urlComps, 0, array(), array( PHP_URL_HOST, PHP_URL_PORT, PHP_URL_PATH ) ), '/' ) ) ) ) );
		}
		else
		{
			$requestRes = Wp::RemoteGet( 'https://localhost/kinsta-clear-cache-all', array( 'timeout' => 5, 'sslverify' => false ) );
			$requestRes = Wp::RemoteGet( 'https://localhost/kinsta-clear-cache-cdn', array( 'timeout' => 5, 'sslverify' => false ) );

		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Kinsta: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( Gen::DoesFuncExist( '\\PagelyCachePurge::purgePath' ) )
	{
		$logInfo = '';

		if( $url )
		{
			$logInfo = 'URL \'' . $url . '\' invalid';
            if( $urlComps = Net::UrlParse( $url ) )
				if( isset( $urlComps[ 'path' ] ) )
				{
					( new \PagelyCachePurge() ) -> purgePath( $urlComps[ 'path' ] . '(.*)' );
					$logInfo = 'URL \'' . $url . '\' purged';
				}
		}
		else
		{
			( new \PagelyCachePurge() ) -> purgeAll();
			$logInfo = 'Purged all';
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Pagely: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( Gen::DoesFuncExist( '\\CDN_Clear_Cache_Api::cache_api_call' ) )
	{
		$logInfo = '';

		if( $url )
		{
            if( $urlComps = Net::UrlParse( $url ) )
			{
				\CDN_Clear_Cache_Api::cache_api_call( array( Net::UrlDeParse( $urlComps, 0, array(), array( PHP_URL_PATH, PHP_URL_QUERY ) ) ), 'purge' );
				$logInfo = 'URL \'' . $url . '\' purged';
			}
			else
				$logInfo = 'URL \'' . $url . '\' invalid';
		}
		else if( Gen::DoesFuncExist( 'CDN_Clear_Cache_Hooks::purge_cache' ) )
		{
			\CDN_Clear_Cache_Hooks::purge_cache();
			$logInfo = 'Purged all';
		}
		else
			$logInfo = 'Invalid state';

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'RocketNet: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( strpos( ($aSrv[ 'HTTP_X_SERAPH_ACCEL_WARPDRIVE_API' ]??''), '//api.savvii.services' ) !== false ) )
	{
		$requestRes = Gen::E_INVALIDARG;

		if( $url )
		{
			if( $urlComps = Net::UrlParse( $url ) )
				$requestRes = Wp::RemoteRequest( 'PURGE', Net::UrlDeParse( $urlComps ) . 'purge', array( 'sslverify' => false, 'headers' => array( 'X-PURGE-HOST' => ($urlComps[ 'host' ]??null), 'X-PURGE-PATH-REGEX' => ($urlComps[ 'path' ]??'') . '.*' ) ) );
		}
		else
		{
			if( $urlComps = Net::UrlParse( Wp::GetSiteRootUrl() ) )
				$requestRes = Wp::RemoteRequest( 'PURGE', Net::UrlDeParse( $urlComps ) . 'purge', array( 'sslverify' => false, 'headers' => array( 'X-PURGE-HOST' => ($urlComps[ 'host' ]??null) ) ) );
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Savvii: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( defined( 'SiteGround_Optimizer\\VERSION' ) || strpos( $hostname, 'siteground.eu' ) !== false ) )
	{
		if( function_exists( 'sg_cachepress_purge_cache' ) )
		{
			$logInfo = '';

			if( Gen::DoesFuncExist( '\\SiteGround_Optimizer\\Supercacher\\Supercacher::get_instance' ) && Gen::DoesFuncExist( '\\SiteGround_Optimizer\\Supercacher\\Supercacher::purge_cache_request' ) && Gen::DoesFuncExist( '\\SiteGround_Optimizer\\Supercacher\\Supercacher::purge_cache' ) )
			{
				if( $url )
					\SiteGround_Optimizer\Supercacher\Supercacher::get_instance() -> purge_cache_request( $url, false );
				else
					\SiteGround_Optimizer\Supercacher\Supercacher::purge_cache();
			}

			if( $url )
			{
				sg_cachepress_purge_cache( $url );
				$logInfo = 'URL \'' . $url . '\' purged';
			}
			else if( function_exists( 'sg_cachepress_purge_everything' ) )
			{
				sg_cachepress_purge_everything();
				$logInfo = 'Purged all';
			}
			else
				$logInfo = 'Invalid state';

			wp_cache_flush();

			if( Gen::DoesFuncExist( '\\SiteGround_Optimizer\\Supercacher\\Supercacher::delete_assets' ) )
				\SiteGround_Optimizer\Supercacher\Supercacher::delete_assets();

			if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
				LogWrite( 'SiteGround: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
		}
		else
		{
			$requestRes = Gen::E_INVALIDARG;

			if( $url )
			{
				if( $urlComps = Net::UrlParse( $url ) )
				{
					$urlComps[ 'scheme' ] = 'http';
					$urlPurge = Net::UrlDeParse( $urlComps, 0, array( PHP_URL_QUERY, PHP_URL_FRAGMENT ) );
					if( isset( $urlComps[ 'query' ] ) )
						$urlPurge .= '(.*)';
					$requestRes = _CacheExt_SockDoRequest( '127.0.0.1', 'PURGE', $urlPurge );
				}
			}
			else
				$requestRes = _CacheExt_SockDoRequest( '127.0.0.1', 'PURGE', Wp::GetSiteRootUrl( '/(.*)' ) );

			if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
				LogWrite( 'SiteGround: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
		}
	}

	if( ( isset( $aSrv[ 'HTTP_X_ZXCS_VHOST' ] ) && ( strpos( $hostname, 'zxcs' ) !== false ) ) )
	{
		$urlPurge = $url;
		if( !$urlPurge )
			$urlPurge = Wp::GetSiteRootUrl() . '?purgeAll';

		$requestRes = Wp::RemoteRequest( 'PURGE', $urlPurge, array( 'sslverify' => false, 'headers' => array( 'X-Purge-ZXCS' => 'true', 'host-ZXCS' => ($aSrv[ 'HTTP_HOST' ]??'') ) ) );

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Vimexx: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( Gen::DoesFuncExist( '\\WpeCommon::purge_varnish_cache' ) )
	{
		$logInfo = '';

		try
		{
			if( $url )
			{
				$ctx = new AnyObj();
				$ctx -> urlComps = Net::UrlParse( $url );

				if( $ctx -> urlComps )
				{
					$ctx -> cb =
						function( $ctx, $paths )
						{
							if( count( $paths ) == 1 && $paths[ 0 ] == '.*' )
								$paths = array( Net::UrlDeParse( $ctx -> urlComps, 0, array(), array( PHP_URL_PATH, PHP_URL_QUERY ) ) );
							return( $paths );
						};

					add_filter( 'wpe_purge_varnish_cache_paths', array( $ctx, 'cb' ) );
					\WpeCommon::purge_varnish_cache();
					remove_filter( 'wpe_purge_varnish_cache_paths', array( $ctx, 'cb' ) );

					$logInfo = 'URL \'' . $url . '\' cache purged';
				}
				else
					$logInfo = 'URL \'' . $url . '\' invalid';
			}
			else
			{

				\WpeCommon::purge_varnish_cache();

				$logInfo = 'Purged all cache';
			}
        }
		catch( \Exception $e )
		{
			$logInfo = ( string )$e;
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'WPEngine: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( Gen::DoesFuncExist( '\\Tenweb_Manager\\Helper::clear_cache' ) )
	{
		\Tenweb_Manager\Helper::clear_cache();

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( '10web (Tenweb): Cleared', Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( defined( 'CLP_VARNISH_VERSION' ) ) )
	{
		if( !Gen::DoesFuncExist( 'ClpVarnishCacheManager::purge_url' ) )
			@include_once( __DIR__ . '/../clp-varnish-cache/class.varnish-cache-manager.php' );

		$logInfo = '';

		if( $url )
		{
			if( Gen::DoesFuncExist( 'ClpVarnishCacheManager::purge_url' ) )
			{
				try
				{
					$clp_varnish_cache_manager = new \ClpVarnishCacheManager();
					$clp_varnish_cache_manager -> purge_url( $url );

					$logInfo = 'URL \'' . $url . '\' purged';
				}
				catch( \Exception $e )
				{
					$logInfo = $ex -> getMessage();
				}
				unset( $clp_varnish_cache_manager );
			}
			else
				$logInfo = 'Invalid state';
		}
		else
		{
			if( Gen::DoesFuncExist( 'ClpVarnishCacheManager::purge_host' ) && Gen::DoesFuncExist( 'ClpVarnishCacheManager::purge_tag' ) )
			{
				try
				{
					$clp_varnish_cache_manager = new \ClpVarnishCacheManager();

					{
						$host = Wp::SanitizeText( ($aSrv[ 'HTTP_HOST' ]??null) );
						if( !empty( $host ) )
							$clp_varnish_cache_manager -> purge_host( $host );
						unset( $host );
					}

					{
						$cache_tag_prefix = $clp_varnish_cache_manager -> get_cache_tag_prefix();
						if( !empty( $cache_tag_prefix ) )
							$clp_varnish_cache_manager -> purge_tag( $cache_tag_prefix );
						unset( $cache_tag_prefix );
					}

					$logInfo = 'Purged all';
				}
				catch( \Exception $e )
				{
					$logInfo = $ex -> getMessage();
				}
				unset( $clp_varnish_cache_manager );
			}
			else
				$logInfo = 'Invalid state';
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'CloudPanel: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( Gen::DoesFuncExist( 'Endurance_Page_Cache::purge_all' ) ) )
	{
		$logInfo = '';

		global $epc;

		if( $url )
		{
			if( Gen::DoesFuncExist( 'Endurance_Page_Cache::purge_single' ) )
			{
				try
				{
					$epc -> purge_single( $url );

					$logInfo = 'URL \'' . $url . '\' purged';
				}
				catch( \Exception $e )
				{
					$logInfo = $ex -> getMessage();
				}
				unset( $clp_varnish_cache_manager );
			}
			else
				$logInfo = 'Invalid state';
		}
		else
		{
			try
			{
				$epc -> purge_all();

				$logInfo = 'Purged all';
			}
			catch( \Exception $e )
			{
				$logInfo = $ex -> getMessage();
			}
			unset( $clp_varnish_cache_manager );
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Endurance Page Cache: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( Gen::GetArrField( $sett, array( 'cache', 'sucuri', 'apiKey' ), '' ) )
	{

		if( $url )
		{
			$urlPurge = Net::UrlParse( $url );
			$urlPurge = Gen::GetArrField( $urlPurge, array( 'path' ), '' );
		}

		$requestRes = Wp::RemoteRequest( 'POST', 'https://waf.sucuri.net/api?v2', array( 'body' => 'k=' . Gen::GetArrField( $sett, array( 'cache', 'sucuri', 'apiKey' ), '' ) . '&s=' . Gen::GetArrField( $sett, array( 'cache', 'sucuri', 'apiSecret' ), '' ) . '&a=clear_cache' . ( $urlPurge ? ( '&file=' . rawurlencode( $urlPurge ) ) : '' ), 'headers' => array( 'Content-Type' => 'application/x-www-form-urlencoded' ), 'sslverify' => false ) );
		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Sucuri: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( Gen::DoesFuncExist( 'pantheon_clear_edge_all' ) ) )
	{
		$logInfo = '';

		if( $url )
		{
			if( Gen::DoesFuncExist( 'pantheon_clear_edge_paths' ) )
			{
				try
				{
					$urlPurge = Net::UrlParse( $url );
					$urlPurge = Gen::GetArrField( $urlPurge, array( 'path' ), '' );
					pantheon_clear_edge_paths( array( $urlPurge ) );

					$logInfo = 'URL \'' . $url . '\' purged';
				}
				catch( \Exception $e )
				{
					$logInfo = $ex -> getMessage();
				}
			}
			else
				$logInfo = 'Invalid state';
		}
		else
		{
			try
			{
				pantheon_clear_edge_all();

				$logInfo = 'Purged all';
			}
			catch( \Exception $e )
			{
				$logInfo = $ex -> getMessage();
			}
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Pantheon Cache: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( Gen::DoesFuncExist( '\\Servebolt\\Optimizer\\CachePurge\\WordPressCachePurge\\WordPressCachePurge::purgeAll' ) ) )
	{
		$logInfo = '';

		if( $url )
		{
			if( Gen::DoesFuncExist( '\\Servebolt\\Optimizer\\CachePurge\\WordPressCachePurge\\WordPressCachePurge::purgeByUrl' ) )
			{
				try
				{
					\Servebolt\Optimizer\CachePurge\WordPressCachePurge\WordPressCachePurge::purgeByUrl( $url, false );

					$logInfo = 'URL \'' . $url . '\' purged';
				}
				catch( \Exception $e )
				{
					$logInfo = $ex -> getMessage();
				}
			}
			else
				$logInfo = 'Invalid state';
		}
		else
		{
			try
			{
				\Servebolt\Optimizer\CachePurge\WordPressCachePurge\WordPressCachePurge::purgeAll();

				$logInfo = 'Purged all';
			}
			catch( \Exception $e )
			{
				$logInfo = $ex -> getMessage();
			}
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Servebolt Cache: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( Gen::DoesFuncExist( '\\Edge_Cache_Atomic::purge_domain' ) ) )
	{
		$logInfo = '';

		if( $url )
		{
			try
			{
				$oPlatform = new \Edge_Cache_Atomic();
				$actions = array( 'auto_purge_url' );
				$aTags = array(
					'platform'     => $oPlatform -> get_platform_type(),
					'wp_domain'    => $oPlatform -> get_domain_name(),
					'wp_actions'   => implode( ',', $actions ),
					'wp_action'    => array_keys( $actions ),
					'domain_purge' => 'no',
					'urls_cnt'     => 1,
					'purge_count'  => count( $actions ),
					'batcache'     => 'success',
				);
				$logInfo = 'URL \'' . $url . '\' ' . ( $oPlatform -> purge_uris( array( $url ), $aTags ) ? 'purged' : 'not purged' );
			}
			catch( \Exception $e )
			{
				$logInfo = $ex -> getMessage();
			}
		}
		else
		{
			try
			{
				$oPlatform = new \Edge_Cache_Atomic();
				$actions = array( 'auto_purge_all' );
				$aTags = array(
					'platform'     => $oPlatform -> get_platform_type(),
					'wp_domain'    => $oPlatform -> get_domain_name(),
					'wp_actions'   => implode( ',', $actions ),
					'wp_action'    => array_keys( $actions ),
					'domain_purge' => 'yes',
					'urls_cnt'     => 0,
					'purge_count'  => count( $actions ),
					'batcache'     => 'success',
				);
				$logInfo = ( $oPlatform -> purge_domain( $oPlatform -> get_domain_name(), $aTags ) ? 'Purged all' : 'Not purged all' );
			}
			catch( \Exception $e )
			{
				$logInfo = $ex -> getMessage();
			}
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Pressable Cache: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( ($aSrv[ 'HTTP_X_SERAPH_ACCEL_H_PLATFORM' ]??null) == 'Hostinger' ) )
	{
		$logInfo = '';

		if( $url )
		{

		}
		else
		{
			wp_cache_flush();

			$logInfo = 'Purged all';
		}

		if( $logInfo && ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'Hostinger: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}

	if( ( isset( $aSrv[ 'HTTP_X_SERAPH_ACCEL_CW_ALLOWED_IP' ] ) || @preg_match( '@/home/.*?cloudways.*@', __DIR__ ) ) )
	{

		{
			if( $url )
			{
				$method = 'URLPURGE';
				$urlRequest = $url;
			}
			else
			{
				$method = 'PURGE';
				$urlRequest = Wp::GetSiteRootUrl( '.*' );
			}

			$urlComps = Net::UrlParse( $urlRequest );
			$requestRes = $urlComps ? _CacheExt_SockDoRequest( '127.0.0.1', $method, $urlRequest, array( 'Host' => ($urlComps[ 'host' ]??''), 'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.36' ), null, null ) : Gen::E_INVALIDARG;

			if( strlen( Gen::GetArrField( $requestRes, array( 'body' ), '' ) ) )
				Gen::SetArrField( $requestRes, array( 'body' ), '' );

			if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
				LogWrite( 'CloudWays (Varhish): ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
		}

		if( defined( 'CDN_SITE_ID' ) && defined( 'CDN_SITE_TOKEN' ) && ( $urlFpcMicroservice = getenv( 'FPC_ENV' ) ) )
		{
			$data = array(
				'urls'     => array(),
				'appToken' => CDN_SITE_TOKEN,
				'appId'    => CDN_SITE_ID,
				'platform' => 'fmp',
			);

			if( $url )
			{
				$endpoint_path = 'purge-fpc-url';
				$data[ 'urls' ][] = $url;
			}
			else
			{
				$endpoint_path = 'purge-fpc-domain';
				$data[ 'urls' ][] = Wp::GetSiteRootUrl( '', false );

				if( Wp::IsMultisite() && !is_subdomain_install() )
				{
					$endpoint_path = 'purge-fpc-sub-dir';
					foreach( $data[ 'urls' ] as &$urlE )
						$urlE = Gen::SetLastSlash( $urlE, false );
					unset( $urlE );
				}
				else
				{
					foreach( $data[ 'urls' ] as &$urlE )
					{
						$urlE = trim( $urlE );
						$urlE = ltrim( $urlE, 'https:' );
						$urlE = ltrim( $urlE, '//' );
						$urlE = Gen::SetLastSlash( $urlE, false );
					}
					unset( $urlE );
				}
			}

			if( strpos( $aSrv[ 'DOCUMENT_ROOT' ], 'cloudwaysstagingapps.com' ) !== false || strpos( $aSrv[ 'DOCUMENT_ROOT' ], 'cloudwaysapps.com' ) !== false )
				$data[ 'platform' ] = 'fp';

			$data = @json_encode( $data );
			$urlFpcMicroservice = Gen::SetLastSlash( $urlFpcMicroservice ) . $endpoint_path;

			$requestRes =
				Net::RemoteRequest

				( 'POST', $urlFpcMicroservice, array( 'timeout' => 4, 'sslverify' => false, 'body' => $data, 'referer' => home_url(), 'user-agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . get_bloginfo( 'url' ), 'headers' => array( 'Accept' => 'application/json', 'Content-Type' => 'application/json', 'Content-Length' => strlen( $data ) ) ) );

			if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
				LogWrite( 'CloudWays (CloudFlare): ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
		}
	}

	if( Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'zoneId' ), '' ) )
	{

		$requestBody = array();
		if( $url )
		{
			if( Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'urlByPrfx' ), false ) )
			{
				$requestBody[ 'prefixes' ] = array( Net::GetUrlWithoutProto( Net::UrlDeParse( Net::UrlParse( $url ), 0, array(), array( PHP_URL_SCHEME, PHP_URL_HOST, PHP_URL_PORT, PHP_URL_PATH ) ) ) );
			}
			else
			{
				$requestBody[] = $url;

				$requestBody = array( 'files' => $requestBody );
			}
		}
		else
			$requestBody[ 'purge_everything' ] = true;

		$requestRes = _CloudFlare_API_Call( null, $sett, 'POST', '/purge_cache', $requestBody );

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache update' );
	}
	else if( Gen::DoesFuncExist( '\\Cloudflare\\APO\\WordPress\\Hooks::purgeCacheEverything' ) )
	{
		$logInfo = '';

		if( $url )
		{
			( new CloudFlareHooksEx() ) -> purgeUrl( $url );
			$logInfo = 'URL \'' . $url . '\' purged';
		}
		else
		{
			( new CloudFlareHooksEx() ) -> purgeAll();
			$logInfo = 'Purged all';
		}

		if( ($sett[ 'log' ]??null) && ($sett[ 'logScope' ][ 'srvClr' ]??null) )
			LogWrite( 'CloudFlare: ' . $logInfo, Ui::MsgInfo, 'Server/cloud cache update' );
	}
}

function _CloudFlare_API_Call( $transport, $sett, $method, $endpoint, $data = null, $timeout = 5 )
{
	$aHdr = array( 'Content-Type' => 'application/json' );
	switch( Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'auth' ), '' ) )
	{
		case 'key':
			$aHdr[ 'X-Auth-Email' ] = Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'email' ), '' );
			$aHdr[ 'X-Auth-Key' ] = Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'apiKey' ), '' );
			break;
		case 'token':
			$aHdr[ 'Authorization' ] = 'Bearer ' . Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'apiToken' ), '' );
			break;
	}

	return( Wp::RemoteRequest( $method, 'https://api.cloudflare.com/client/v4/zones/' . rawurlencode( Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'zoneId' ), '' ) ) . $endpoint, array( 'body' => $data ? json_encode( $data ) : null, 'headers' => $aHdr, 'timeout' => $timeout, 'transport' => $transport ) ) );
}

function CloudFlare_Update_CacheRule( $sett )
{

	$sCloudFlarePlan = null;

	$ctxMs = new AnyObj();
	$ctxMs -> siteUrl = Gen::SetLastSlash( Wp::GetSiteRootUrl(), true );

	if( !Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'zoneId' ), '' ) )
		return( Gen::S_FALSE );

	$bEnable = Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'cache' ), false );
	$bNeedGeo = Gen::GetArrField( $sett, array( 'cache', 'views' ), false ) && Gen::GetArrField( $sett, array( 'cache', 'viewsGeo', 'enable' ), false );

	$aRule = array(
		'enabled'     => Gen::GetArrField( $sett, array( 'cache', 'enable' ), false ) && ( $sCloudFlarePlan === 'Enterprise' || !$bNeedGeo ) && $bEnable,

		'description' => 'Seraph-Accel Page Caching for \'' . Net::GetUrlWithoutProto( Gen::SetLastSlash( $ctxMs -> siteUrl, false ) ) . '\' (Auto)',

		'action'      => 'set_cache_settings',

		'action_parameters' => array(
			'cache'    => true,
			'additional_cacheable_ports' => array(),
			'browser_ttl' => array(
				'mode'    => 'bypass',

			),
			'vary'  => array(
				'default' => array(
					'action' => 'normalize',
				),
			),
			'edge_ttl' => array(
				'mode'            => 'respect_origin',
				'status_code_ttl' => array(

					array( 'status_code_range' => [ 'from' => 400, 'to' => 599 ], 'value' => -1 ),
				),
			),
		),

		'expression'  => 'http.request.method eq"GET"and http.request.uri.path.extension in{"""html""htm""php"}',
	);

	$aCacheRuleId = Gen::GetArrField( Plugin::DataGet(), array( 'cloudFlarePageCacheRuleId' ), array() );
	if( ($aCacheRuleId[ 'zone' ]??null) != Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'zoneId' ), '' ) )
		$aCacheRuleId = array();

	if( !$aRule[ 'enabled' ] && !$aCacheRuleId )
		return( Gen::S_FALSE );

	if( $aRule[ 'enabled' ] )
	{
		$aSiteUrl = Net::UrlParse( $ctxMs -> siteUrl );
		if( !$aSiteUrl )
			return( Gen::E_INTERNAL );

		$ctxMs -> aPathExcl = array();

		if( Wp::IsMultisite() && !Gen::Constant( 'SUBDOMAIN_INSTALL' ) && get_current_blog_id() == BLOG_ID_CURRENT_SITE )
		{
			$ctxMs -> cb =
				function( $ctxMs, $siteId, $site, $sett, $availablePlugins )
				{
					if( $siteId == 'm' )
						return;

					$addrSubSite = Gen::SetLastSlash( Wp::GetSiteRootUrl(), true );

					$aSiteUrl = Net::UrlParse( $addrSubSite );
					$ctxMs -> aPathExcl[ $aSiteUrl[ 'path' ] ] = 1;
				}
			;

			_DropInInit_EnumSites( array( $ctxMs, 'cb' ), $sett );
		}

		$bCtxActive = !Gen::GetArrField( $sett, array( 'cache', 'ctx' ), false ) || !Gen::GetArrField( $sett, array( 'cache', 'ctxSkip' ), false );

		$aCookieExcl = array( 'wordpress_test_cookie' => 1 );

		$aArgExcl = null;
		if( !Gen::GetArrField( $sett, array( 'cache', 'exclArgsAll' ), true ) )
			$aArgExcl = array( 'seraph_accel_gf' => 1 );

		{
			$ctxMs -> aPathExcl[ $aSiteUrl[ 'path' ] . 'wp-admin' ] = 1;
			$ctxMs -> aPathExcl[ Gen::SetLastSlash( Net::UrlDeParse( Net::UrlParse( get_admin_url() ), 0, array(), array( PHP_URL_PATH ) ), false ) ] = 1;

			$ctxMs -> aPathExcl[ $aSiteUrl[ 'path' ] . 'wp-login' ] = 1;
			$ctxMs -> aPathExcl[ $aSiteUrl[ 'path' ] . 'wp-cron' ] = 1;

		}

		if( Gen::GetArrField( $sett, array( 'cache', 'views' ), false ) )
		{
			$bNeedSepDeviceTypes = false;
			{
				$nDeviceGrp = 0;
				foreach( Gen::GetArrField( $sett, array( 'cache', 'viewsDeviceGrps' ), array() ) as $viewsDeviceGrp )
					if( ($viewsDeviceGrp[ 'enable' ]??null) )
						$nDeviceGrp++;

				$bNeedSepDeviceTypes = $nDeviceGrp > 0;
			}

			if( $sCloudFlarePlan === 'Enterprise' )
			{
				$aRule[ 'action_parameters' ][ 'cache_key' ][ 'user' ][ 'device_type' ] = $bNeedSepDeviceTypes;
				$aRule[ 'action_parameters' ][ 'cache_key' ][ 'user' ][ 'geo' ] = $bNeedGeo;
			}
			else
			{
				$aRule[ 'action_parameters' ][ 'cache_key' ][ 'cache_by_device_type' ] = $bNeedSepDeviceTypes;

			}

			foreach( Gen::GetArrField( $sett, array( 'cache', 'viewsGrps' ), array() ) as $viewsGrp )
			{
				if( !($viewsGrp[ 'enable' ]??null) )
					continue;

				if( is_array( $aCookieExcl ) )
				{
					foreach( Gen::GetArrField( $viewsGrp, array( 'cookies' ), array() ) as $cookieExpr )
					{
						$cookieExpr = ExprConditionsSet_Parse( $cookieExpr );
						$cookieExpr = end( $cookieExpr )[ 'expr' ];
						if( $delim = IsStrRegExp( $cookieExpr ) )
						{
							$cookieExpr = IsStrRegExpWithSimpStrSrch( $cookieExpr, $delim );
							if( !$cookieExpr )
							{
								$aCookieExcl = null;
								break;
							}
						}

						$aCookieExcl[ $cookieExpr ] = 1;
					}
				}

			}
		}

		{
			if( is_array( $aCookieExcl ) )
				foreach( Gen::GetArrField( $sett, array( 'cache', 'exclCookies' ), array() ) as $exclCookie )
					$aCookieExcl[ $exclCookie ] = 1;

			if( $bCtxActive )
			{
				if( is_array( $aCookieExcl ) )
					$aCookieExcl[ 'wordpress_logged_in' ] = 1;

				foreach( Gen::GetArrField( $sett, array( 'cache', 'ctxGrps' ), array() ) as $ctxGrp )
				{
					if( !($ctxGrp[ 'enable' ]??null) )
						continue;

					if( is_array( $aCookieExcl ) )
					{
						foreach( Gen::GetArrField( $ctxGrp, array( 'cookies' ), array() ) as $cookieExpr )
						{
							$cookieExpr = ExprConditionsSet_Parse( $cookieExpr );
							$cookieExpr = end( $cookieExpr )[ 'expr' ];
							if( $delim = IsStrRegExp( $cookieExpr ) )
							{
								$cookieExpr = IsStrRegExpWithSimpStrSrch( $cookieExpr, $delim );
								if( !$cookieExpr )
								{
									$aCookieExcl = null;
									break;
								}
							}

							$aCookieExcl[ $cookieExpr ] = 1;
						}
					}
				}
			}
		}

		if( is_array( $aArgExcl ) )
		{
			foreach( Gen::GetArrField( $sett, array( 'cache', 'exclArgs' ), array() ) as $exclArg )
			{
				if( $delim = IsStrRegExp( $exclArg ) )
				{
					$exclArg = IsStrRegExpWithSimpStrSrch( $exclArg, $delim );
					if( !$exclArg )
					{
						$aArgExcl = null;
						break;
					}
				}

				$aArgExcl[ $exclArg ] = 1;
			}
		}

		if( $bCtxActive )
		{
			foreach( Gen::GetArrField( $sett, array( 'cache', 'ctxGrps' ), array() ) as $ctxGrp )
			{
				if( !($ctxGrp[ 'enable' ]??null) )
					continue;

				if( is_array( $aArgExcl ) )
					foreach( Gen::GetArrField( $ctxGrp, array( 'args' ), array() ) as $arg )
						$aArgExcl[ $arg ] = 1;
			}
		}

		{
			if( isset( $aSiteUrl[ 'port' ] ) && $aSiteUrl[ 'port' ] != 80 && $aSiteUrl[ 'port' ] != 443 )
				$aRule[ 'action_parameters' ][ 'additional_cacheable_ports' ][] = ( int )$aSiteUrl[ 'port' ];

			$aRule[ 'expression' ] .= 'and http.host eq"' . _CloudFlare_EscRuleStr( $aSiteUrl[ 'host' ] ) . '"';
			if( $aSiteUrl[ 'path' ] != '/' )
				$aRule[ 'expression' ] .= 'and http.request.uri.path wildcard"' . _CloudFlare_EscRuleStr( $aSiteUrl[ 'path' ] ) . '*"';

			if( $ctxMs -> aPathExcl )
			{
				$ctxMs -> aPathExcl = array_filter( array_keys( $ctxMs -> aPathExcl ), 'is_string' );

				$aRule[ 'expression' ] .= 'and not(';
				$aRule[ 'expression' ] .= implode( 'or ', array_map( function( $v ) { return( 'http.request.uri.path wildcard"' . _CloudFlare_EscRuleStr( $v ) . '*"' ); }, $ctxMs -> aPathExcl ) );
				$aRule[ 'expression' ] .= ')';
			}
		}

		if( is_array( $aCookieExcl ) )
		{
			$aCookieExcl = array_keys( $aCookieExcl );

			foreach( $aCookieExcl as $cookieExcl )
				$aRule[ 'expression' ] .= 'and not http.cookie wildcard"*' . _CloudFlare_EscRuleStr( $cookieExcl ) . '*"';
		}
		else
			$aRule[ 'expression' ] .= 'and http.cookie eq""';

		if( is_array( $aArgExcl ) )
		{
			$aArgExcl = array_keys( $aArgExcl );

			foreach( $aArgExcl as $argExcl )
				$aRule[ 'expression' ] .= 'and not http.request.uri.query wildcard"*' . _CloudFlare_EscRuleStr( $argExcl ) . '*"';
		}
		else
		{
			$aQueryFirstArgIncl = array( 'seraph_accel_gi', 'seraph_accel_gp', 'seraph_accel_ai' );

			$aRule[ 'expression' ] .= 'and(http.request.uri.query eq""';
			foreach( $aQueryFirstArgIncl as $queryFirstArgIncl )
				$aRule[ 'expression' ] .= 'or http.request.uri.query wildcard"' . _CloudFlare_EscRuleStr( $queryFirstArgIncl ) . '=*"';
			$aRule[ 'expression' ] .= ')';
		}
	}

	$transport = null;

	$requestRes = _CloudFlare_API_Call( $transport, $sett, 'GET', '/rulesets/phases/http_request_cache_settings/entrypoint', null, 15 );
	$hr = Net::GetHrFromWpRemoteGet( $requestRes, false, true );

	if( $hr != Gen::S_OK && $hr != Gen::E_NOT_FOUND )
	{
		Gen::LastErrDsc_Set( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes, true, true ) );
		if( ($sett[ 'log' ]??null) )
			LogWrite( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgErr, 'Server/cloud cache enabling' );
		return( $hr );
	}

	$body = json_decode( wp_remote_retrieve_body( $requestRes ), true );

	if( $hr == Gen::E_NOT_FOUND || empty( ($body[ 'result' ][ 'id' ]??null) ) )
	{
		if( !$bEnable )
			return( Plugin::DataUpdateFlds( array( 'cloudFlarePageCacheRuleId' => null ) ) );
		return( _CloudFlare_Update_CacheRule_HandleResponse( _CloudFlare_API_Call( $transport, $sett, 'PUT', '/rulesets/phases/http_request_cache_settings/entrypoint', array( 'rules' => array( $aRule ) ), 15 ), $sett ) );
	}

	$ruleset_id  = ($body[ 'result' ][ 'id' ]??null);
	$target_rule = null;
	foreach( ( array )($body[ 'result' ][ 'rules' ]??array()) as $rule )
	{
		if( ( !empty( ($aCacheRuleId[ 'rule' ]??null) ) && $rule[ 'id' ] === $aCacheRuleId[ 'rule' ] ) || ( ($rule[ 'description' ]??null) === $aRule[ 'description' ] ) )
		{
			$target_rule = $rule;
			break;
		}
	}

	if( !$target_rule )
	{
		if( !$bEnable )
			return( Plugin::DataUpdateFlds( array( 'cloudFlarePageCacheRuleId' => null ) ) );
		return( _CloudFlare_Update_CacheRule_HandleResponse( _CloudFlare_API_Call( $transport, $sett, 'POST', '/rulesets/' . $ruleset_id . '/rules', $aRule, 15 ), $sett ) );
	}

	$target_id = $target_rule[ 'id' ];

	if( !$bEnable )
	{
		Plugin::DataUpdateFlds( array( 'cloudFlarePageCacheRuleId' => null ) );

		$requestRes = _CloudFlare_API_Call( $transport, $sett, 'DELETE', '/rulesets/' . $ruleset_id . '/rules/' . $target_id, null, 15 );
		$hr = Net::GetHrFromWpRemoteGet( $requestRes, false, true );

		if( $hr != Gen::S_OK )
		{
			Gen::LastErrDsc_Set( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes, true, true ) );
			if( ($sett[ 'log' ]??null) )
				LogWrite( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgErr, 'Server/cloud cache enabling' );
		}

		return( $hr );
	}

	if( ($aCacheRuleId[ 'rule' ]??'') !== $target_id || ($aCacheRuleId[ 'ruleset' ]??'') !== $ruleset_id )
		Plugin::DataUpdateFlds( array( 'cloudFlarePageCacheRuleId' => array( 'zone' => Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'zoneId' ), '' ), 'ruleset' => $ruleset_id, 'rule' => $target_id ) ) );

	if( _CloudFlare_Update_CacheRule_IsEqual( $target_rule, $aRule ) )
		return( Gen::S_FALSE );

	return( _CloudFlare_Update_CacheRule_HandleResponse( _CloudFlare_API_Call( $transport, $sett, 'PATCH', '/rulesets/' . $ruleset_id . '/rules/' . $target_id, $aRule, 15 ), $sett, $target_id ) );

}

function _CloudFlare_EscRuleStr( $v )
{
	if( is_array( $v ) )
		return( array_map( 'seraph_accel\\_CloudFlare_EscRuleStr', $v ) );
	return( Gen::StrReplaceKeyed( array( '\\' => '\\\\', '"' => '\\"', '*' => '\\*' ), $v ) );
}

function _CloudFlare_Update_CacheRule_IsEqual( $existing_rule, $new_payload )
{

	if( !isset( $new_payload[ 'enabled' ] ) )
		$new_payload[ 'enabled' ] = true;

	$filtered_existing = array_intersect_key( $existing_rule, $new_payload );

	$normalize = function( &$arr ) use( &$normalize )
	{
		if( !is_array( $arr ) )
			return;

		if( array_keys( $arr ) !== range( 0, count( $arr ) - 1 ) )
			ksort( $arr );

		foreach( $arr as &$val )
			$normalize( $val );
	};

	$normalize( $filtered_existing );
	$normalize( $new_payload );

	return( wp_json_encode( $filtered_existing ) === wp_json_encode( $new_payload ) );
}

function _CloudFlare_Update_CacheRule_HandleResponse( $requestRes, $sett, $known_rule_id = null )
{
	$hr = Net::GetHrFromWpRemoteGet( $requestRes, false, true );
	if( $hr != Gen::S_OK )
	{
		Gen::LastErrDsc_Set( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes, true, true ) );
		if( ($sett[ 'log' ]??null) )
			LogWrite( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgErr, 'Server/cloud cache enabling' );
		return( $hr );
	}

	$data = json_decode( wp_remote_retrieve_body( $requestRes ), true );

	if( empty( $data[ 'success' ] ) )
	{
		Gen::LastErrDsc_Set( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes, true, true ) );
		if( ($sett[ 'log' ]??null) )
			LogWrite( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgErr, 'Server/cloud cache enabling' );
		return( Gen::E_FAIL );
	}

	$ruleset_id = ($data[ 'result' ][ 'id' ]??'');
	$rules = ($data[ 'result' ][ 'rules' ]??array());

	if( !$known_rule_id && !empty( $rules ) )
	{
		$last_rule = end( $rules );
		$known_rule_id = ($last_rule[ 'id' ]??'');
	}

	if( $ruleset_id && $known_rule_id )
		Plugin::DataUpdateFlds( array( 'cloudFlarePageCacheRuleId' => array( 'zone' => Gen::GetArrField( $sett, array( 'cache', 'cloudflare', 'zoneId' ), '' ), 'ruleset' => $ruleset_id, 'rule' => $known_rule_id ) ) );

	if( ($sett[ 'log' ]??null) )
		LogWrite( 'CloudFlare: ' . _CacheExt_GetResponseResString( $requestRes ), Ui::MsgInfo, 'Server/cloud cache enabling' );
	return( Gen::S_OK );
}

