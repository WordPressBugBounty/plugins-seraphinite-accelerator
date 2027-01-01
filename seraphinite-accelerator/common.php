<?php

namespace seraph_accel;

if( !defined( 'ABSPATH' ) )
	exit;

require_once( __DIR__ . '/Cmn/Gen.php' );
require_once( __DIR__ . '/Cmn/Ui.php' );
require_once( __DIR__ . '/Cmn/Fs.php' );
require_once( __DIR__ . '/Cmn/Db.php' );
require_once( __DIR__ . '/Cmn/Img.php' );
require_once( __DIR__ . '/Cmn/Plugin.php' );

const PLUGIN_SETT_VER								= 212;
const PLUGIN_DATA_VER								= 1;
const PLUGIN_EULA_VER								= 1;
const QUEUE_DB_VER									= 4;
const PLUGIN_STAT_VER								= 1;
const PLUGIN_EXTTOOLS_VER							= 1;

function OnOptRead_Sett( $sett, $verFrom )
{
	if( $verFrom == 5 )
	{
		$verFrom = 6;

		if( Gen::GetArrField( $sett, array( 'cache', 'updPostDeps' ), array() ) === array( '/' ) )
			unset( $sett[ 'cache' ][ 'updPostDeps' ] );
	}

	if( $verFrom == 7 )
	{
		$verFrom = 8;

		if( Gen::GetArrField( $sett, array( 'cache', 'lazyInvTmp' ), false ) )
			Gen::SetArrField( $sett, array( 'cache', 'lazyInvForcedTmp' ), true );
	}

	if( $verFrom && $verFrom < 9 )
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'groupFont' ), Gen::GetArrField( $sett, array( 'contPr', 'css', 'groupNonCrit' ), false ) );

	if( $verFrom && $verFrom < 10 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'normUrl' ), true );
		Gen::SetArrField( $sett, array( 'contPr', 'normUrlMode' ), 2 );
	}

	if( $verFrom && $verFrom < 11 )
		Gen::SetArrField( $sett, array( 'contPr', 'lazy', 'bjs' ), false );

	if( $verFrom && $verFrom < 12 )
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'sepImp' ), false );

	if( $verFrom && $verFrom < 17 )
		Gen::SetArrField( $sett, array( 'cache', 'updPostOp' ), 0 );

	if( $verFrom && $verFrom < 20 )
		Gen::SetArrField( $sett, array( 'contPr', 'frm', 'lazy', 'elmntrBg' ), false );

	if( $verFrom && $verFrom < 21 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'updPostDeps' ), Op_DepItems_MigrateFromOld( Gen::GetArrField( $sett, array( 'cache', 'updPostDeps' ), array() ) ) );
		Gen::SetArrField( $sett, array( 'cache', 'updAllDeps' ), Op_DepItems_MigrateFromOld( Gen::GetArrField( $sett, array( 'cache', 'updAllDeps' ), array() ) ) );
	}

	if( $verFrom && $verFrom < 22 )
		Gen::SetArrField( $sett, array( 'contPr', 'frm', 'lazy', 'youTubeFeed' ), false );

	if( $verFrom && $verFrom < 24 )
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'szAdaptBg' ), false );

	if( $verFrom && $verFrom < 26 )
		Gen::SetArrField( $sett, array( 'cache', 'chunks', 'js' ), false );

	if( $verFrom && $verFrom < 27 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'webp', 'redir' ), Gen::GetArrField( $sett, array( 'contPr', 'img', 'redirWebp' ) ) );
		unset( $sett[ 'contPr' ][ 'img' ][ 'redirWebp' ] );

		Gen::SetArrField( $sett, array( 'contPr', 'img', 'webp', 'enable' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'avif', 'enable' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'avif', 'redir' ), false );
	}

	if( $verFrom && $verFrom < 28 )
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'lazy', 'del3rd' ), false );

	if( $verFrom && $verFrom < 29 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'sldBdt' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrBgSldshw' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'corrErr' ), true );
	}

	if( $verFrom && $verFrom < 30 )
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'prtThSkel' ), false );

	if( $verFrom && $verFrom < 31 )
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'lazy', 'smoothAppear' ), true );

	if( $verFrom && $verFrom < 32 )
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'fltsmThBgFill' ), false );

	if( $verFrom && $verFrom < 33 )
		Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items' ), array() );

	if( $verFrom && $verFrom < 34 )
	{
		$grps = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items' ), array() );
		$grps[ '@' ] = Gen::GetArrField( OnOptGetDef_Sett(), array( 'contPr', 'grps', 'items', '@' ), array() );
		Gen::SetArrField( $grps, array( '@', 'enable' ), 0 );

		Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items' ), $grps );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ukSldshw' ), false );
	}

	if( $verFrom && $verFrom < 35 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'sldN2Ss' ), false );

		if( $verFrom >= 34 )
		{
			$sklExclDef = array(
				'matchAll(.//*[@class]/@class, "@(?:post|page|postid|pageid|-id|image|term|item|avatar|user|link_wishlist)[\\-_]([\\da-f]+)@i")',
				'matchAll(.//*[@id]/@id, "@[\\-_]([\\da-f]+)@i")',
			);

			foreach( Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items' ), array() ) as $grpId => $grp )
			{
				Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklExcl', '+' ), $sklExclDef[ 0 ] );
				Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklExcl', '+' ), $sklExclDef[ 1 ] );
			}
		}
	}

	if( $verFrom && $verFrom < 36 )
		Gen::SetArrField( $sett, array( 'cache', 'srvClr' ), false );

	if( $verFrom && $verFrom < 37 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'swBdt' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'tdThumbCss' ), false );
	}

	if( $verFrom && $verFrom < 38 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmsKitImgCmp' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'haCrsl' ), false );
	}

	if( $verFrom && $verFrom < 39 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrTabs' ), false );
	}

	if( $verFrom && $verFrom < 40 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'phtncThmb' ), true );
	}

	if( $verFrom && $verFrom < 42 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'normalize' ), Gen::GetArrField( $sett, array( 'contPr', 'normalize' ), 0 ) | 512 );
	}

	if( $verFrom && $verFrom < 43 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrVids' ), false );
	}

	if( $verFrom && $verFrom < 44 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'procIntervalShort' ), Gen::GetArrField( $sett, array( 'cache', 'procInterval' ), 0 ) );
	}

	if( $verFrom && $verFrom < 45 )
	{
		$sklExclPrevDef = array(
			'matchAll(.//*[@class]/@class, "@(?:post|page|postid|pageid|-id|image|term|item|avatar|user|link_wishlist)[\\-_]([\\da-f]+)@i")',
			'matchAll(.//*[@id]/@id, "@[\\-_]([\\da-f]+)@i")',
			'.//svg[@width="0"][@height="0"]',
			'.//body[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")][contains(concat(" ",normalize-space(@class)," ")," single-product ")]//*[match(concat(" ",normalize-space(@class)," "),"@[\\s\\-]products\\s@")]/*',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," product ")]/@class, "@\\sproduct_cat-[^\\s]+@", "@\\sproduct_tag-[^\\s]+@", "@\\spa_[^\\s]+@")',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce-product-attributes-item ")]/@class, "@\\swoocommerce-product-attributes-item--attribute_[^\\s]+@")',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," comment-author-")]/@class, "@\\scomment-author-[^\\s]+@")',
		);

		$sklExclPrev2Def = array(
			'.//svg[@width="0"][@height="0"]',
			'.//body[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")][contains(concat(" ",normalize-space(@class)," ")," single-product ")]//*[contains(concat(" ",normalize-space(@class)," ")," products ")]/*',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," product ")]/@class, "@\\sproduct_cat-[^\\s]+@", "@\\sproduct_tag-[^\\s]+@", "@\\spa_[^\\s]+@")',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce-product-attributes-item ")]/@class, "@\\swoocommerce-product-attributes-item--attribute_[^\\s]+@")',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," comment-author-")]/@class, "@\\scomment-author-[^\\s]+@")',
			'matchAll(.//*[@class]/@class, "@(?:post|page|postid|pageid|-id|image|term|item|avatar|user|link_wishlist)[\\-_]([\\da-f]+)@i")',
			'matchAll(.//*[@id]/@id, "@[\\-_]([\\da-f]+)@i")',
		);

		$sklExclPrev3Def = array(
			'.//svg[@width="0"][@height="0"]',
			'.//body[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")][contains(concat(" ",normalize-space(@class)," ")," single-product ")]//*[contains(concat(" ",normalize-space(@class)," ")," products ")]/*',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," product ")]/@class, "@\\sproduct_cat-[^\\s]+@", "@\\sproduct_tag-[^\\s]+@", "@\\spa_[^\\s]+@")',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce-product-attributes-item ")]/@class, "@\\swoocommerce-product-attributes-item--attribute_[^\\s]+@")',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," comment-author-")]/@class, "@\\scomment-author-[^\\s]+@")',
			'matchAll(.//*[@class]/@class, "@\\s(?:post|postid|menu-item|avatar|user|elementor-repeater-item)[\\-_]([\\da-f]+)@i")',
			'matchAll(.//*[@id]/@id, "@[\\-_]([\\da-f]+)(?:[\\s\\-_]|$)@i")',
		);

		$sklExclPrev4Def = array(
			'.//body[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")][contains(concat(" ",normalize-space(@class)," ")," single-product ")]//*[contains(concat(" ",normalize-space(@class)," ")," products ")]/*',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," product ")]/@class, "@\\sproduct_cat-[^\\s]+@", "@\\sproduct_tag-[^\\s]+@", "@\\spa_[^\\s]+@")',
			'.//svg[@width="0"][@height="0"]',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce ")]//*[contains(concat(" ",normalize-space(@class)," ")," comment-author-")]/@class, "@\\scomment-author-[^\\s]+@")',
			'matchAll(.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce-product-attributes-item ")]/@class, "@\\swoocommerce-product-attributes-item--attribute_[^\\s]+@")',
			'matchAll(.//*[@id]/@id, "@[\\-_]([\\da-f]+)(?:[\\s\\-_]|$)@i")',
			'matchAll(.//*[@class]/@class, "@(?:post|page|postid|pageid|-id|image|term|item|avatar|user|link_wishlist)[\\-_]([\\da-f]+)@i")',
		);

		$sklExclDef = array(
			'.//br', './/script', './/style', './/link', './/head',
			'.//svg[@width="0"][@height="0"]',
		);

		$sklCssSelExclDef = array(
			'@[\\.#][\\w\\-]*[\\-_]([\\da-f]+)[\\W_]@i',
			'@\\.(?:product_cat|product_tag|pa|woocommerce-product-attributes-item--attribute|comment-author)[\\-_]([\\w\\-]+)@i',
		);

		foreach( Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items' ), array() ) as $grpId => $grp )
		{
			$sklExclCur = Gen::GetArrField( $grp, array( 'sklExcl' ), array() );
			if( Gen::ArrEqual( $sklExclCur, $sklExclPrevDef ) || Gen::ArrEqual( $sklExclCur, $sklExclPrev2Def ) || Gen::ArrEqual( $sklExclCur, $sklExclPrev3Def ) || Gen::ArrEqual( $sklExclCur, $sklExclPrev4Def ) )
			{
				Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklSrch' ), true );
				Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklCssSelExcl' ), $sklCssSelExclDef );
				Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklExcl' ), $sklExclDef );
			}
			else
			{
				Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklSrch' ), false );
				Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklCssSelExcl' ), array() );
				foreach( array( './/br', './/script', './/style', './/link', './/head' ) as $sklExclItem )
					Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', $grpId, 'sklExcl', '+' ), $sklExclItem );
			}
		}
	}

	if( $verFrom && $verFrom < 46 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'jetMobMenu' ), false );
	}

	if( $verFrom && $verFrom < 48 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrNavMenu' ), false );
	}

	if( $verFrom && $verFrom < 49 )
		Gen::SetArrField( $sett, array( 'cache', 'srv' ), false );

	if( $verFrom && $verFrom < 51 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviMvImg' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviMvText' ), false );
	}

	if( $verFrom && $verFrom < 52 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrAdvTabs' ), false );
	}

	if( $verFrom && $verFrom < 54 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'useTimeoutClnForWpNonce' ), false );
	}

	if( $verFrom && $verFrom < 55 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'sldRev' ), false );
	}

	if( $verFrom && $verFrom < 57 )
	{
		$v = Gen::GetArrField( $sett, array( 'contPr', 'js', 'clickDelay' ) );
		if( $v !== null )
		{
			Gen::SetArrField( $sett, array( 'contPr', 'js', 'clk', 'delay' ), $v );
			unset( $sett[ 'contPr' ][ 'js' ][ 'clickDelay' ] );
		}

		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtGal' ), false );
	}

	if( $verFrom && $verFrom < 58 )
	{
		foreach( Gen::GetArrField( $sett, array( 'cache', 'updPostDeps' ), array() ) as $i => $dep )
		{
			if( Gen::StrStartsWith( $dep, '@pageNums' ) || Gen::StrStartsWith( $dep, '@commentPageNums' ) )
			{
				$dep = '@post@{ID}:' . $dep;
				Gen::SetArrField( $sett, array( 'cache', 'updPostDeps', $i ), $dep );
			}
		}
	}

	if( $verFrom && $verFrom < 59 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviVidBox' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'js', 'clk', 'exclDef', '+' ), './/a[contains(concat(" ",normalize-space(@class)," ")," et_pb_video_play ")]' );
	}

	if( $verFrom && $verFrom < 60 )
	{
		$aExcl = Gen::GetArrField( $sett, array( 'contPr', 'js', 'clk', 'exclDef' ), array() );
		if( !in_array( './/*[starts-with(@href,"#elementor-action")]', $aExcl ) )
			Gen::SetArrField( $sett, array( 'contPr', 'js', 'clk', 'exclDef', '+' ), './/*[starts-with(@href,"#elementor-action")]' );
		if( !in_array( './/a[@e-action-hash]', $aExcl ) )
			Gen::SetArrField( $sett, array( 'contPr', 'js', 'clk', 'exclDef', '+' ), './/a[@e-action-hash]' );
	}

	if( $verFrom && $verFrom < 62 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'scrlSeq' ), false );
	}

	if( $verFrom && $verFrom < 63 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'fusionBgVid' ), false );
	}

	if( $verFrom && $verFrom < 64 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'js', 'groupExcls' ), array() );
	}

	if( $verFrom && $verFrom < 65 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'normAgent' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'js', 'groupExclMdls' ), false );
	}

	if( $verFrom && $verFrom < 66 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'procWorkInt' ), 0.0 );
		Gen::SetArrField( $sett, array( 'cache', 'procPauseInt' ), 0.0 );
	}

	if( $verFrom && $verFrom < 67 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cln', 'cmtsExcl' ), Gen::GetArrField( $sett, array( 'contPr', 'minCmtsExcl' ), array() ) );
		Gen::SetArrField( $sett, array( 'contPr', 'cln', 'cmts' ), Gen::GetArrField( $sett, array( 'contPr', 'min' ), false ) );
		unset( $sett[ 'contPr' ][ 'minCmtsExcl' ] );
	}

	if( $verFrom && $verFrom < 68 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'mkImgSrcSet' ), false );
	}

	if( $verFrom && $verFrom < 69 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'woodmartPrcFlt' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'txpTagGrps' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviMvSld' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviMvFwHdr' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviDsmGal' ), false );
	}

	if( $verFrom && $verFrom < 70 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'eaelSmpMnu' ), false );
	}

	if( $verFrom && $verFrom < 74 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'suTabs' ), false );
	}

	if( $verFrom && $verFrom < 75 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'upbBgImg' ), false );
	}

	if( $verFrom && $verFrom < 76 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrAni' ), false );
	}

	if( $verFrom && $verFrom < 77 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'the7MblHdr' ), false );
	}

	if( $verFrom && $verFrom < 79 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrAccrdn' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wbwPrdFlt' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wpStrs' ), false );
	}

	if( $verFrom && $verFrom < 81 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ukBgImg' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ukAni' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'tmHdr' ), false );
	}

	if( $verFrom && $verFrom < 82 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'qodefApprAni' ), false );
	}

	if( $verFrom && $verFrom < 83 )
	{
		{
			$autoExcls = Gen::GetArrField( $sett, array( 'contPr', 'css', 'nonCrit', 'autoExcls' ), array() );
			foreach( array( '@\\.animated@', '@\\.qodef-qi--appeared@', '@\\.uk-animation-@', '@\\.show-mobile-header@' ) as $autoExclsExpr )
				if( !in_array( $autoExclsExpr, $autoExcls ) )
					$autoExcls[] = $autoExclsExpr;
			Gen::SetArrField( $sett, array( 'contPr', 'css', 'nonCrit', 'autoExcls' ), $autoExcls );
		}

		{
			$contCss = Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom', 'elementor-vis', 'data' ) );
			if( is_string( $contCss ) )
			{
				$contCss = str_replace( 'body.seraph-accel-js-lzl-ing-ani .elementor-invisible', 'body.seraph-accel-js-lzl-ing-ani .elementor-invisible:not([data-lzl-an])', $contCss );
				Gen::SetArrField( $sett, array( 'contPr', 'css', 'custom', 'elementor-vis', 'data' ), $contCss );
			}
		}
	}

	if( $verFrom && $verFrom < 84 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'fsnEqHghtCols' ), false );
	}

	if( $verFrom && $verFrom < 86 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtImgCrsl' ), false );
	}

	if( $verFrom && $verFrom < 87 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ukGrid' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ukModal' ), false );
		Gen::SetArrField( $sett, array( 'cache', 'chkNotMdfSince' ), false );
	}

	if( $verFrom && $verFrom < 88 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ukHghtVwp' ), Gen::GetArrField( $sett, array( 'contPr', 'cp', 'tmHdr' ), false ) );

		{
			$autoExcls = Gen::GetArrField( $sett, array( 'contPr', 'css', 'nonCrit', 'autoExcls' ), array() );
			foreach( array( '@\\.uk-modal@', '@\\.uk-first-column@', '@\\.uk-grid-margin@', '@\\.uk-grid-stack@', ) as $autoExclsExpr )
				if( !in_array( $autoExclsExpr, $autoExcls ) )
					$autoExcls[] = $autoExclsExpr;
			Gen::SetArrField( $sett, array( 'contPr', 'css', 'nonCrit', 'autoExcls' ), $autoExcls );
		}

		{
			$contCss = Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom', 'tm', 'data' ) );
			if( is_string( $contCss ) )
			{
				$contCss = str_replace( array( ".uk-flex[uk-height-viewport*=\"offset-top: true\"],\r\n.uk-flex[uk-height-viewport*=\"offset-top:true\"] {\r\n\tmin-height: calc(100vh - 1px*var(--tm-header-placeholder-cy));\r\n}\r\n\r\n", "--tm-header-placeholder-cy" ), array( "", "--uk-header-placeholder-cy" ), $contCss );
				Gen::SetArrField( $sett, array( 'contPr', 'css', 'custom', 'tm', 'data' ), $contCss );
			}
		}

		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ukNavBar' ), false );
	}

	if( $verFrom && $verFrom < 89 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviVidBg' ), false );
	}

	if( $verFrom && $verFrom < 91 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'merimagBgImg' ), false );
	}

	if( $verFrom && $verFrom < 92 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrSpltAni' ), false );
	}

	if( $verFrom && $verFrom < 93 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'fsnAni' ), false );
	}

	if( $verFrom && $verFrom < 94 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'astrRsp' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'thrvAni' ), false );
		Gen::SetArrField( $sett, array( 'cache', 'forceAdvCache' ), false );
	}

	if( $verFrom && $verFrom < 95 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'mdcrLdng' ), false );
		Gen::SetArrField( $sett, array( 'asyncUseRe' ), false );
	}

	if( $verFrom && $verFrom < 96 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'prmmprssLzStls' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviLzStls' ), false );
	}

	if( $verFrom && $verFrom < 97 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrPremNavMenu' ), false );
	}

	if( $verFrom && $verFrom < 98 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'deinlLrg' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'vidJs' ), false );
	}

	if( $verFrom && $verFrom < 99 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'upbAni' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'the7Ani' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ultRspnsv' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ultVcHd' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'mnmgImg' ), true );
	}

	if( $verFrom && $verFrom < 100 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'tldBgImg' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'jqVide' ), false );
	}

	if( $verFrom && $verFrom < 101 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviVidFr' ), false );
	}

	if( $verFrom && $verFrom < 102 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wprAniTxt' ), false );
	}

	if( $verFrom && $verFrom < 104 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'fltsmThAni' ), false );
	}

	if( $verFrom && $verFrom < 105 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtAvoShcs' ), false );
	}

	if( $verFrom && $verFrom < 106 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviAni' ), false );
	}

	if( $verFrom && $verFrom < 107 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrHdr' ), false );
	}

	if( $verFrom && $verFrom < 108 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ntBlueThRspnsv' ), false );
	}

	if( $verFrom && $verFrom < 109 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'phloxThRspnsv' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'phloxThAni' ), false );
	}

	if( $verFrom && $verFrom < 110 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrPremScrl' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviHdr' ), false );
	}

	if( $verFrom && $verFrom < 111 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'brcksAni' ), false );
	}

	if( $verFrom && $verFrom < 112 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrTrxAni' ), false );
	}

	if( $verFrom && $verFrom < 113 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wprTabs' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooSctrCntDwnTmr' ), false );
	}

	if( $verFrom && $verFrom < 115 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'lazyInvInitTmp' ), true );
	}

	if( $verFrom && $verFrom < 116 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'ctxSkip' ), false );
	}

	if( $verFrom && $verFrom < 117 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrPremTabs' ), false );
	}

	if( $verFrom && $verFrom < 118 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooJs' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'sbThAni' ), false );
	}

	if( $verFrom && $verFrom < 119 )
	{
		Gen::SetArrField( $sett, array( 'asyncMode' ), Gen::GetArrField( $sett, array( 'asyncUseRe' ), false ) ? 're' : '' );
		unset( $sett[ 'asyncUseRe' ] );
	}

	if( $verFrom && $verFrom < 120 )
	{
		{
			$aCacheExt = Gen::GetArrField( $sett, array( 'contPr', 'img', 'cacheExt' ), array() );
			foreach( $aCacheExt as &$eCacheExt )
				if( Gen::StrPosArr( $eCacheExt, array( 'cdninstagram', 'googleusercontent', ) ) !== false )
					$eCacheExt = 'crit:' . $eCacheExt;
			unset( $eCacheExt );
			Gen::SetArrField( $sett, array( 'contPr', 'img', 'cacheExt' ), $aCacheExt );
		}

		Gen::SetArrField( $sett, array( 'contPr', 'js', 'groupCritSpec' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'js', 'critSpec' ), array( 'timeout' => array( 'enable' => true, 'v' => 0, ), 'items' => array(), ) );

		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'lottGen' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmsKitLott' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrShe' ), false );
	}

	if( $verFrom && $verFrom < 121 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'kdncThAni' ), false );
	}

	if( $verFrom && $verFrom < 122 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'jetLott' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviPrld' ), false );
	}

	if( $verFrom && $verFrom < 123 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviStck' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrStck' ), Gen::GetArrField( $sett, array( 'contPr', 'cp', 'elmntrHdr' ), false ) );
		Gen::UnsetArrField( $sett, array( 'contPr', 'cp', 'elmntrHdr' ) );

		Gen::SetArrField( $sett, array( 'contPr', 'js', 'scrlDelay' ), 0 );
	}

	if( $verFrom && $verFrom < 124 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'mdknThRspnsv' ), false );
	}

	if( $verFrom && $verFrom < 125 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'szAdaptImg' ), false );
	}

	if( $verFrom && $verFrom < 126 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'jetCrsl' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'jetCrslPst' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrPremCrsl' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'sprflMenu' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'sldRev_SmthLd' ), false );
	}

	if( $verFrom && $verFrom < 127 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'jqJpPlr' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'prstPlr' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'ultAni' ), false );
	}

	if( $verFrom && $verFrom < 128 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'bfrJs' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'excl' ), array() );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtLott' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtWooPrdImgs' ), false );

		{
			$contCss = Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom', 'rev-slider', 'data' ) );
			if( is_string( $contCss ) )
			{
				$contCss = preg_replace( '@height:\\s*100vh\\s*!important@', 'height: calc(100vh - var(--lzl-rs-offs-y)) !important', $contCss );
				$contCss = preg_replace( '@margin-top:\\s*-100vh\\s*!important@', 'margin-top: calc(-100vh + var(--lzl-rs-offs-y)) !important', $contCss );
				Gen::SetArrField( $sett, array( 'contPr', 'css', 'custom', 'rev-slider', 'data' ), $contCss );
			}
		}

		{
			$contCss = Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom', 'n2-ss-slider', 'data' ) );
			if( is_string( $contCss ) )
			{
				$contCss = preg_replace( '@\\.n2-ss-slider:not\\(\\.n2-ss-loaded\\):not\\(\\[data-ss-carousel\\]\\)\\s+\\[data-slide-public-id="1"\\]\\s+\\.n2-ss-layers-container,\\s*\\.n2-ss-slider:not\\(\\.n2-ss-loaded\\)\\s+\\.n2-ss-slider-controls-advanced\\s*{\\s*opacity:@', ".n2-ss-slider:not(.n2-ss-loaded):not([data-ss-carousel]) [data-slide-public-id=\"1\"] .n2-ss-layers-container,\n.n2-ss-slider:not(.n2-ss-loaded):not([data-ss-carousel]) .n2-ss-slide-backgrounds [data-public-id=\"1\"],\n.n2-ss-slider:not(.n2-ss-loaded) .n2-ss-slider-controls-advanced {\n\topacity:", $contCss );
				Gen::SetArrField( $sett, array( 'contPr', 'css', 'custom', 'n2-ss-slider', 'data' ), $contCss );
			}
		}
	}

	if( $verFrom && $verFrom < 129 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'img', 'szAdaptDpr' ), false );

		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'esntlsThAni' ), false );

		{
			$contCss = Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom', 'rev-slider', 'data' ) );
			if( is_string( $contCss ) )
			{
				$contCss = preg_replace( '@height:\\s*calc\\(100vh\\s*@', 'height: calc(var(--seraph-accel-dvh) ', $contCss );
				$contCss = preg_replace( '@margin-top:\\s*calc\\(-100vh\\s*@', 'margin-top: calc(-1*var(--seraph-accel-dvh) ', $contCss );
				Gen::SetArrField( $sett, array( 'contPr', 'css', 'custom', 'rev-slider', 'data' ), $contCss );
			}
		}
	}

	if( $verFrom && $verFrom < 130 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrStrtch' ), false );
	}

	if( $verFrom && $verFrom < 131 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'lazy', 'p' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'beThAni' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'xooelTabs' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtCntr' ), false );

		Gen::SetArrField( $sett, array( 'cache', 'cntLen' ), true );
	}

	if( $verFrom && $verFrom < 133 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'jqSldNivo' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'upbCntVid' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrcFlt' ), false );

		{
			$contCss = Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom', 'n2-ss-slider', 'data' ) );
			if( is_string( $contCss ) )
			{
				$contCss = str_replace( '[data-slide-public-id="1"]', '[data-slide-public-id][data-lzl-first="1"]', $contCss );
				$contCss = str_replace( '[data-public-id="1"]', '[data-public-id][data-lzl-first="1"]', $contCss );
				Gen::SetArrField( $sett, array( 'contPr', 'css', 'custom', 'n2-ss-slider', 'data' ), $contCss );
			}
		}
	}

	if( $verFrom && $verFrom < 134 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'sldRev7' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'font', 'deinlLrg' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'font', 'deinlLrgSize' ), 512 );
	}

	if( $verFrom && $verFrom < 135 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'ctxContPr' ), true );
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'font', 'optLoadNameExpr' ), '' );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtPrmLott' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviDataAni' ), false );
	}

	if( $verFrom && $verFrom < 136 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'opAgentPostpone' ), false );
	}

	if( $verFrom && $verFrom < 137 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'lazy', 'own' ), true );
	}

	if( $verFrom && $verFrom < 138 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'nktrLott' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'grnshftPbAosOnceAni' ), false );
	}

	if( $verFrom && $verFrom < 139 )
	{
		foreach( Gen::GetArrField( $sett, array( 'contPr', 'cdn', 'items' ), array() ) as $i => $settCdnItem )
			Gen::SetArrField( $sett, array( 'contPr', 'cdn', 'items', $i, 'sa' ), false );
	}

	if( $verFrom && $verFrom < 140 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'comprAsync' ), false );

		Gen::SetArrField( $sett, array( 'contPr', 'img', 'szAdaptAsync' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'szAdaptOnDemand' ), false );

		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'grnshftPbAosAni' ), false );
	}

	if( $verFrom && $verFrom < 141 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooTabs' ), false );
	}

	if( $verFrom && $verFrom < 142 )
	{
		if( Gen::GetArrField( $sett, array( 'cache', 'exclArgsAll' ), false ) )
			Gen::SetArrField( $sett, array( 'cache', 'skipArgsEnable' ), false );
		else
		{
			Gen::SetArrField( $sett, array( 'cache', 'skipArgsEnable' ), true );
			if( Gen::GetArrField( $sett, array( 'cache', 'skipArgsAll' ), false ) )
				Gen::SetArrField( $sett, array( 'cache', 'exclArgsAll' ), true );
		}
	}

	if( $verFrom && $verFrom < 143 )
	{

		$grps = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items' ), array() );
		$grps[ '@a' ] = Gen::GetArrField( OnOptGetDef_Sett(), array( 'contPr', 'grps', 'items', '@a' ), array() );
		Gen::SetArrField( $grps, array( '@a', 'enable' ), 0 );
		Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items' ), $grps );

	}

	if( $verFrom && $verFrom < 144 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'js', 'prvntDblInit' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'strmtbUpcTmr' ), false );

		{
			$grpsExcl = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), array() );
			foreach( array(
				'r=:@#[\\w\\-]+@' =>
					'@#([\\w\\-]+)@',

				'@\\.(?:product_cat|product_tag|category|tag|term|pa|woocommerce-product-attributes-item--attribute|comment-author)[\\-_]([\\w\\-]+)@i' =>
					'@\\.(?:product_cat|product_tag|video_tag|category|categories|tag|term|pa|woocommerce-product-attributes-item--attribute|comment-author)[\\-_]([\\w\\-]+)@i'
				) as $f => $r )
				if( ( $i = array_search( $f, $grpsExcl ) ) !== false )
					$grpsExcl[ $i ] = $r;
			Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), $grpsExcl );
		}

		{
			if( array_search( '@(?:^|\\s)svg(?:$|[\\s\\.#\\[])@', Gen::GetArrField( OnOptGetDef_Sett(), array( 'contPr', 'css', 'nonCrit', 'autoExcls' ), array() ) ) === false )
				Gen::SetArrField( $sett, array( 'contPr', 'css', 'nonCrit', 'autoExcls', '+' ), '@(?:^|\\s)svg(?:$|[\\s\\.#\\[])@' );
		}
	}

	if( $verFrom && $verFrom < 145 )
	{
		{
			$grpsExcl = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), array() );
			foreach( array(
				'@#([\\w\\-]+)@' =>
					'@#([\\w\\-\\%]+)@',
				) as $f => $r )
				if( ( $i = array_search( $f, $grpsExcl ) ) !== false )
					$grpsExcl[ $i ] = $r;

			if( array_search( '@[^[:alnum:]]eb-(?:row|column|text|accordion(?:-item|))-([[:alnum:]]+)[^[:alnum:]\\-_]@i', $grpsExcl ) === false && ( $i = array_search( '@[\\.#][\\w\\-]*[\\-_]([\\da-f]+)[\\W_]@i', $grpsExcl ) ) !== false )
				array_splice( $grpsExcl, $i, 0, array( '@[^[:alnum:]]eb-(?:row|column|text|accordion(?:-item|))-([[:alnum:]]+)[^[:alnum:]\\-_]@i' ) );

			Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), $grpsExcl );
		}
	}

	if( $verFrom && $verFrom < 146 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'frm', 'lazy', 'own' ), true );

		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrBg' ), Gen::GetArrField( $sett, array( 'contPr', 'frm', 'lazy', 'enable' ), false ) && Gen::GetArrField( $sett, array( 'contPr', 'frm', 'lazy', 'elmntrBg' ), false ) );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'youTubeFeed' ), Gen::GetArrField( $sett, array( 'contPr', 'frm', 'lazy', 'enable' ), false ) && Gen::GetArrField( $sett, array( 'contPr', 'frm', 'lazy', 'youTubeFeed' ), false ) );

		unset( $sett[ 'contPr' ][ 'frm' ][ 'lazy' ][ 'elmntrBg' ] );
		unset( $sett[ 'contPr' ][ 'frm' ][ 'lazy' ][ 'youTubeFeed' ] );

		{
			$grpsExcl = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), array() );
			foreach( array(
				'@\\.(?:product_cat|product_tag|video_tag|category|categories|tag|term|pa|woocommerce-product-attributes-item--attribute|comment-author)[\\-_]([\\w\\-]+)@i' =>
					'@\\.(?:product_cat|product_tag|video_tag|category|categories|tag|term|label-term|pa|label-attribute-pa|woocommerce-product-attributes-item-|comment-author)[\\-_]([\\w\\-]+)@i',
				) as $f => $r )
				if( ( $i = array_search( $f, $grpsExcl ) ) !== false )
					$grpsExcl[ $i ] = $r;

			Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), $grpsExcl );
		}
	}

	if( $verFrom && $verFrom < 147 )
	{
		{
			$grpsExcl = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), array() );
			foreach( array(
				'@[\\.#][\\w\\-]*[\\-_]([\\da-f]+)[\\W_]@i' =>
					'@[\\.#][\\w\\-\\:\\@\\\\]*[\\-_]([\\da-f]+)[\\W_]@i',
				) as $f => $r )
				if( ( $i = array_search( $f, $grpsExcl ) ) !== false )
					$grpsExcl[ $i ] = $r;

			Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), $grpsExcl );
		}

		{
			$autoExcls = Gen::GetArrField( $sett, array( 'contPr', 'css', 'nonCrit', 'autoExcls' ), array() );
			foreach( array( '@\\.uk-modal@', '@\\.uk-first-column@', '@\\.uk-grid-margin@', '@\\.uk-grid-stack@', '@\\.et_pb_column@', ) as $autoExclsExpr )
				if( !in_array( $autoExclsExpr, $autoExcls ) )
					$autoExcls[] = $autoExclsExpr;
			Gen::SetArrField( $sett, array( 'contPr', 'css', 'nonCrit', 'autoExcls' ), $autoExcls );
		}
	}

	if( $verFrom && $verFrom < 148 )
	{
		if( strlen( trim( Gen::GetArrField( $sett, array( 'cache', 'nginx', 'fastCgiDir' ), '' ) ) ) )
			Gen::SetArrField( $sett, array( 'cache', 'nginx', 'method' ), 'direct' );
		else
			Gen::SetArrField( $sett, array( 'cache', 'nginx', 'method' ), '3rdp' );

		Gen::SetArrField( $sett, array( 'cache', 'fastTmpOpt' ), false );
	}

	if( $verFrom && $verFrom < 149 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'hrrCntDwnTmr' ), false );
	}

	if( $verFrom && $verFrom < 150 )
	{
		{
			$grpsExcl = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), array() );
			foreach( array(
				'@\\.(?:product_cat|product_tag|video_tag|category|categories|tag|term|label-term|pa|label-attribute-pa|woocommerce-product-attributes-item-|comment-author)[\\-_]([\\w\\-]+)@i' =>
					'@\\.(?:category|categories|tag|term|label-term|pa|label-attribute-pa|woocommerce-product-attributes-item-|comment-author|(?\'ENUM_TAXONOMIES_NOTBUILTIN\')|(?\'ENUM_POSTTYPES_NOTBUILTINVIEWABLESPEC\'))[\\-_]([\\w\\-]+)@i'
				) as $f => $r )
				if( ( $i = array_search( $f, $grpsExcl ) ) !== false )
					$grpsExcl[ $i ] = $r;
			Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), $grpsExcl );
		}

		Gen::SetArrField( $sett, array( 'cache', 'lazyInvFr' ), false );
		Gen::SetArrField( $sett, array( 'cache', 'timeoutFrCln' ), 60 * 60 );
	}

	if( $verFrom && $verFrom < 151 )
	{
		{
			$grpsExcl = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), array() );
			_UpdTokensArr( $grpsExcl, array( '@\\.kbx-((?\'POST_SLUG\'))@' => 0 ) );
			Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), $grpsExcl );
		}
	}

	if( $verFrom && $verFrom < 152 )
	{
		{
			$grpsExcl = Gen::GetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), array() );
			_UpdTokensArr( $grpsExcl, array(
				'@\\.kbx-((?\'POST_SLUG\'))@' =>
					"r=pslg:@\\.(?:[\\-\\w]+[\\-\\_]|)((?'POST_SLUG'))[\\-\\_\\W]@i",

				'@\\.(?:category|categories|tag|term|label-term|pa|label-attribute-pa|woocommerce-product-attributes-item-|comment-author|(?\'ENUM_TAXONOMIES_NOTBUILTIN\')|(?\'ENUM_POSTTYPES_NOTBUILTINVIEWABLESPEC\'))[\\-_]([\\w\\-]+)@i' =>
					"@\\.(?:[\\-\\w]+[\\-\\_]|)(?:category|categories|tag|term|comment-author|(?'ENUM_TAXONOMIES_NOTBUILTIN'))[\\-\\_]([\\w\\-]+)@i",

				"@\\.(?:[\\-\\w]+[\\-\\_]|)(?:post|page|attachment|(?'ENUM_POSTTYPES_NOTBUILTINVIEWABLESPEC'))[\\-\\_]([\\w\\-]+)@i" =>
					array( "@\\.(?:[\\-\\w]+[\\-\\_]|)(?:category|categories|tag|term|comment-author|(?'ENUM_TAXONOMIES_NOTBUILTIN'))[\\-\\_]([\\w\\-]+)@i", 1 ),

				"r=txnm:@\\.(?:[\\-\\w]+[\\-\\_]|)(category|(?'ENUM_TAXONOMIES_NOTBUILTIN'))[\\-\\_\\W]@i" =>
					array( "@\\.(?:[\\-\\w]+[\\-\\_]|)(?:category|categories|tag|term|comment-author|(?'ENUM_TAXONOMIES_NOTBUILTIN'))[\\-\\_]([\\w\\-]+)@i", 1 ),
			) );
			Gen::SetArrField( $sett, array( 'contPr', 'grps', 'items', '@a', 'sklCssSelExcl' ), $grpsExcl );
		}
	}

	if( $verFrom && $verFrom < 157 )
		Gen::SetArrField( $sett, array( 'cache', 'srvUpd' ), false );

	if( $verFrom && $verFrom < 158 )
	{
		Gen::SetArrField( $sett, array( 'cache', 'updGlobs', 'op' ), Gen::GetArrField( $sett, array( 'cache', 'updTermsOp' ) ) );
		unset( $sett[ 'cache' ][ 'updTermsOp' ] );

		Gen::SetArrField( $sett, array( 'cache', 'updGlobs', 'terms', 'enable' ), Gen::GetArrField( $sett, array( 'cache', 'updTerms' ) ) );
		unset( $sett[ 'cache' ][ 'updTerms' ] );

		Gen::SetArrField( $sett, array( 'cache', 'updGlobs', 'terms', 'deps' ), Gen::GetArrField( $sett, array( 'cache', 'updTermsDeps' ) ) );
		unset( $sett[ 'cache' ][ 'updTermsDeps' ] );
	}

	if( $verFrom && $verFrom < 159 )
	{
		foreach( Gen::GetArrField( $sett, array( 'cache', 'data', 'items' ) ) as $k => $itemData )
		{
			foreach( array( 'exclArgsAll', 'exclArgs', 'skipArgsEnable', 'skipArgsAll', 'skipArgs' ) as $fld )
				Gen::SetArrField( $itemData, array( $fld ), Gen::GetArrField( $sett, array( 'cache', $fld ) ) );
			Gen::SetArrField( $sett, array( 'cache', 'data', 'items', $k ), $itemData );
		}
	}

	if( $verFrom && $verFrom < 162 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviMv' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviSld' ), false );
	}

	if( $verFrom && $verFrom < 163 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtEaelCntdwn' ), false );
	}

	if( $verFrom && $verFrom < 164 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'szAdaptDprMin' ), 100 );
		Gen::SetArrField( $sett, array( 'contPr', 'img', 'lazy', 'plchRast' ), true );

		{
			$fld = array( 'cache', 'viewsCompatGrps', 0, 'agents' );
			$a = Gen::GetArrField( $sett, $fld, array() );
			_UpdTokensArr( $a, array(
				'@\\Wmsie \\d+\\.\\d+\\W@' =>
					'@\\Wmsie \\d+\\.\\d+\\W@i',

				'@\\Wtrident/\\d+\\.\\d+\\W@' =>
					'@\\Wtrident/\\d+\\.\\d+\\W@i',

				'@\\Wyandexmetrika/\\d+\\.\\d+\\W@' =>
					'@\\Wyandexmetrika/\\d+\\.\\d+\\W@i',

				'@\\Wgoogleadsenseinfeed\\W@' =>
					'@\\Wgoogleadsenseinfeed\\W@i',

				'!@\\Wchrome/\\d+\\W@ & @(?:\\W|^)safari/([\\d\\.]+)(?:\\W|$)@ < 603.3.8' =>
					'!@\\WChrome/\\d+\\W@i & @(?:\\W|^)Safari/([\\d\\.]+)(?:\\W|$)@i < 603.3.8',

				'@\\sMac\\sOS\\sX\\s([\\d\\_]+)@i < 10.12.6' =>
					'!@\\WChrome/\\d+\\W@i & @\\sMac\\sOS\\sX\\s([\\d\\_]+)@i < 10.12.6',

				'!@\\Wchrome/\\d+\\W@ & @(?:\\W|^)safari/([\\d\\.]+)(?:\\W|$)@' =>
					'!@\\WChrome/\\d+\\W@i & @(?:\\W|^)Safari/([\\d\\.]+)(?:\\W|$)@i',

				'@\\sMac\\sOS\\sX\\s([\\d\\_]+)@i' =>
					'!@\\WChrome/\\d+\\W@i & @\\sMac\\sOS\\sX\\s([\\d\\_]+)@i',
			) );
			Gen::SetArrField( $sett, $fld, $a );
		}
	}

	if( $verFrom && $verFrom < 165 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooOuPrdGal' ), false );
	}

	if( $verFrom && $verFrom < 166 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallSldBde' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtAniHdln' ), false );
	}

	if( $verFrom && $verFrom < 167 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGall' ), Gen::GetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallSldBde' ), false ) || Gen::GetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtWooPrdImgs' ), false ) );
		Gen::UnsetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallSldBde' ) );
		Gen::UnsetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtWooPrdImgs' ) );
	}

	if( $verFrom && $verFrom < 168 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallAstrThmbsHeight' ), false );
	}

	if( $verFrom && $verFrom < 169 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallFltsmThmbs' ), false );
	}

	if( $verFrom && $verFrom < 172 )
	{
		{
			$fld = array( 'cache', 'updPostDeps' );
			$a = Gen::GetArrField( $sett, $fld, array() );
			_UpdTokensArr( $a, array(
				'@post@{ID}:@pageNums' =>
					'@post@{ID}:@P@LOW:@pageNums',

				'@post@{ID}:@commentPageNums' =>
					'@post@{ID}:@P@LOW:@commentPageNums',

				'@postsBase@{post_type}:<|@pageNums|@commentPageNums>' =>
					'@postsBase@{post_type}:<|@P@LOW:@pageNums|@P@LOW:@commentPageNums>',

				'@postsBase@{post_type}:<|@pageNums>' =>
					'@postsBase@{post_type}:<|@P@LOW:@pageNums>',

				'@termsOfClass@categories@{post_type}@{ID}:<|@pageNums|@commentPageNums>' =>
					'@P@LOW:@termsOfClass@categories@{post_type}@{ID}:<|@pageNums|@commentPageNums>',

				'@termsOfClass@categories@{post_type}@{ID}:<|@pageNums>' =>
					'@P@LOW:@termsOfClass@categories@{post_type}@{ID}:<|@pageNums>',
			) );
			Gen::SetArrField( $sett, $fld, $a );
		}
	}

	if( $verFrom && $verFrom < 174 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'kpPsvStls' ), false );

		Gen::SetArrField( $sett, array( 'cache', 'ctxLazyInv' ), false );
	}

	if( $verFrom && $verFrom < 175 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtCntdwn' ), false );
	}

	if( $verFrom && $verFrom < 176 )
	{
		Gen::SetArrField( $sett, array( 'asyncSmpOpt' ), false );
	}

	if( $verFrom && $verFrom < 177 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'xstrThSwpr' ), false );
	}

	if( $verFrom && $verFrom < 178 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooGsPrdGal' ), false );
	}

	if( $verFrom && $verFrom < 179 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'skipBad' ), false );
		Gen::SetArrField( $sett, array( 'contPr', 'js', 'skipBad' ), false );
	}

	if( $verFrom && $verFrom < 180 )
	{
		if( isset( $sett[ 'cache' ][ '_vPth' ] ) )
		{
			$a = array();
			foreach( Gen::GetArrField( $sett, array( 'cache', '_vPth' ), array() ) as $v )
				if( strpos( ( string )($v[ 'r' ]??null), 'wph-throw-' ) === false )
					$a[] = $v;
			Gen::SetArrField( $sett, array( 'cache', '_vPth' ), base64_encode( Gen::Serialize( $a ) ) );
		}
	}

	if( $verFrom && $verFrom < 181 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrWdgtTmFnfctCntr' ), false );
	}

	if( $verFrom && $verFrom < 182 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallCrftThmbs' ), false );
	}

	if( $verFrom && $verFrom < 185 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'js', 'groupTrC' ), false );
	}

	if( $verFrom && $verFrom < 186 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'btCntSld' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'btMenu' ), false );
	}

	if( $verFrom && $verFrom < 187 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviVidBox2' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wcs' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'slckGen' ), false );
	}

	if( $verFrom && $verFrom < 188 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'bdeSwpr' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'bdeTabs' ), false );
	}

	if( $verFrom && $verFrom < 189 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'tpgbAni' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'diviCntdwnTmr' ), false );
	}

	if( $verFrom && $verFrom < 190 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooNasaPrdGall' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrStckHdr' ), false );
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallSld' ), false );
	}

	if( $verFrom && $verFrom < 191 )
	{
	    Gen::SetArrField( $sett, array( 'cache', 'procEngn' ), 1 );
	}

	if( $verFrom && $verFrom < 192 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'vhcThCarFldGall' ), true );
	}

	if( $verFrom && $verFrom < 194 )
	{
		Gen::SetArrField( $sett, array( 'asyncMgrMaxRunTime' ), 60 );
	}

	if( $verFrom && $verFrom < 195 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'swprGen' ), true );
	}

	if( $verFrom && $verFrom < 196 )
	{
		{
			$a = Gen::GetArrField( $sett, array( 'contPr', 'cp', 'slckGen_a' ), array() );
			foreach( $a as $i => $ai )
			{
				$ai[ 'bps' ] = array( 0 => array() );
				foreach( array( 'slidesToShow', 'slidesToScroll', 'arrows', 'dots', 'infinite', 'centerMode', 'vertical' ) as $fld )
				{
					$ai[ 'bps' ][ 0 ][ $fld ] = $ai[ $fld ];
					unset( $ai[ $fld ] );
				}
				$a[ $i ] = $ai;
			}
			Gen::SetArrField( $sett, array( 'contPr', 'cp', 'slckGen_a' ), $a );
		}

		Gen::SetArrField( $sett,array( 'cache', 'cloudflare', 'auth' ), 'token' );
	}

	if( $verFrom && $verFrom < 199 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrRspnsv' ), false );
	}

	if( $verFrom && $verFrom < 201 )
	{
	    if( Gen::GetArrField( $sett, array( 'contPr', 'rpl', 'items', 0, 'expr' ) ) == '@<head[^>]*>()@' )
			Gen::SetArrField( $sett, array( 'contPr', 'rpl', 'items', 0, 'expr' ), '@<head(?:\\s[^>]*)?>()@' );
	}

	if( $verFrom && $verFrom < 202 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'cp', 'elmntrSknSldshw' ), false );
	}

	if( $verFrom && $verFrom < 203 )
	{

	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'cfEmailDecode' ), false );
	}

	if( $verFrom && $verFrom < 205 )
	{
		{
			$aCacheExt = Gen::GetArrField( $sett, array( 'contPr', 'img', 'cacheExt' ), array() );
			foreach( $aCacheExt as &$eCacheExt )
				if( Gen::StrPosArr( $eCacheExt, array( 'cdninstagram', 'googleusercontent', ) ) !== false && Gen::StrStartsWith( $eCacheExt, 'crit:' ) )
					$eCacheExt = 'imp:' . substr( $eCacheExt, 5 );
			unset( $eCacheExt );
			Gen::SetArrField( $sett, array( 'contPr', 'img', 'cacheExt' ), $aCacheExt );
		}
	}

	if( $verFrom && $verFrom < 206 )
	{
		if( !Gen::GetArrField( $sett, array( 'cache', 'updByTimeout' ) ) )
			Gen::SetArrField( $sett, array( 'cache', 'timeout' ), 0 );
	}

	if( $verFrom && $verFrom < 207 )
	{
	    Gen::SetArrField( $sett, array( 'contPr', 'cp', 'wooPrdGallBeThThmbs' ), false );

		{
			$fld = array( 'cache', 'updPostDeps' );
			$a = Gen::GetArrField( $sett, $fld, array() );

			foreach( $a as &$ae )
				$ae = str_replace( '@P@LOW:', '@PROC@NO:', $ae );
			unset( $ae );

			_UpdTokensArr( $a, array(
				'@post@{ID}:@pageNums' =>
					'@post@{ID}:@PROC@NO:@pageNums',
				'@post@{ID}:@commentPageNums' =>
					'@post@{ID}:@PROC@NO:@commentPageNums',
				'@postsBase@{post_type}:<|@pageNums|@commentPageNums>' =>
					'@postsBase@{post_type}:<|@PROC@NO:@pageNums|@PROC@NO:@commentPageNums>',
				'@termsOfClass@categories@{post_type}@{ID}:<|@pageNums|@commentPageNums>' =>
					'@PROC@NO:@termsOfClass@categories,tags@{post_type}@{ID}:<|@pageNums|@commentPageNums>',
			) );
			Gen::SetArrField( $sett, $fld, $a );
		}
	}

	if( $verFrom && $verFrom < 208 )
	{
		Gen::SetArrField( $sett,array( 'cache', 'cloudflare', 'urlByPrfx' ), false );
	}

	if( $verFrom && $verFrom < 209 )
	{
		{
			$fld = array( 'cache', 'updPostDeps' );
			$a = Gen::GetArrField( $sett, $fld, array() );

			foreach( $a as &$ae )
			{
				$ae = preg_replace( '@\\@(pageNums|commentPageNums)($|[^\\@])@', '@${1}@3,*${2}', $ae );
				$ae = str_replace( '@PROC@NO:@termsOfClass@categories,tags@{post_type}@{ID}', '@PROC@NO:@terms@*@{ID}', $ae );
			}
			unset( $ae );

			Gen::SetArrField( $sett, $fld, $a );
		}
	}

	if( $verFrom && $verFrom < 210 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'quotaGlob' ), array( 'h' => array( 'c' => 0 ), 'd' => array( 'c' => 0 ), 'm' => array( 'c' => 0 ) ) );
	}

	if( $verFrom && $verFrom < 211 )
	{
		{
			static $g_aUserAgentCaseSensitive = array(
				'android' => 'Android', 'bada' => 'Bada', 'incognito' => 'Incognito', 'kindle' => 'Kindle', 'maemo' => 'Maemo', 'mobi' => 'Mobi', 'opera mini' => 'Opera Mini', 's8000' => 'S8000', 'series60' => 'Series60', 'ucbrowser' => 'UCBrowser', 'ucweb' => 'UCWEB', 'webmate' => 'WebMate', 'webos' => 'webOS',
				'240x320' => '240x320', '2.0 mmp' => '2.0 MMP', '\bppc\b' => '@\\bPPC\\b@', 'alcatel' => 'Alcatel', 'amoi' => 'Amoi', 'asus' => 'ASUS', 'au-mic' => 'AU-MIC', 'audiovox' => 'Audiovox', 'avantgo' => 'AvantGo', 'benq' => 'BenQ', 'bird' => 'Bird', 'blackberry' => 'BlackBerry', 'blazer' => 'Blazer', 'cdm' => 'CDM', 'cellphone' => 'CellPhone', 'danger' => 'Danger', 'ddipocket' => 'DDIPOCKET', 'docomo' => 'DoCoMo', 'dopod' => 'Dopod', 'elaine/3.0' => 'Elaine/3.0', 'ericsson' => 'Ericsson', 'eudoraweb' => 'EudoraWeb', 'fly' => 'Fly', 'haier' => 'Haier', 'hiptop' => 'Hiptop', 'hp.ipaq' => 'HP.iPAQ', 'htc' => 'HTC', 'huawei' => 'Huawei', 'i-mobile' => 'i-mobile', 'iemobile' => 'IEMobile', 'iemobile/7' => 'IEMobile/7', 'iemobile/9' => 'IEMobile/9', 'j-phone' => 'J-PHONE', 'kddi' => 'KDDI', 'konka' => 'Konka', 'kwc' => 'KWC', 'kyocera/wx310k' => 'Kyocera/WX310K', 'lenovo' => 'Lenovo', 'lg' => 'LG', 'lg/u990' => 'LG/U990', 'lge vx' => 'LGE VX', 'midp' => 'MIDP', 'midp-2.0' => 'MIDP-2.0', 'mmef20' => 'MMEF20', 'mmp' => 'MMP', 'mobilephone' => 'MobilePhone', 'mot-v' => 'MOT-V', 'motorola' => 'Motorola', 'msie 10.0' => 'MSIE 10.0', 'netfront' => 'NetFront', 'newgen' => 'Newgen', 'newt' => 'NEWT', 'nintendo ds' => 'Nintendo DS', 'nintendo wii' => 'Nintendo Wii', 'nitro' => 'Nitro', 'nokia' => 'Nokia', 'novarra' => 'Novarra', 'o2' => 'O2', 'openweb' => 'OpenWeb', 'opera mobi' => 'Opera Mobi', 'opera.mobi' => 'Opera.Mobi', 'p160u' => 'P160U', 'palm' => 'Palm', 'panasonic' => 'Panasonic', 'pantech' => 'Pantech', 'pdxgw' => 'PDXGW', 'pg' => 'PG', 'philips' => 'Philips', 'phone' => 'Phone', 'playbook' => 'PlayBook', 'playstation portable' => 'PlayStation Portable', 'portalmmm' => 'portalmmm', 'proxinet' => 'ProxiNet', 'psp' => 'PSP', 'qtek' => 'Qtek', 'sagem' => 'Sagem', 'samsung' => 'Samsung', 'sanyo' => 'Sanyo', 'sch' => 'SCH', 'sch-i800' => 'SCH-I800', 'sec' => 'SEC', 'sendo' => 'Sendo', 'sgh' => 'SGH', 'sharp' => 'Sharp', 'sharp-tq-gx10' => 'SHARP-TQ-GX10', 'small' => 'Small', 'smartphone' => 'Smartphone', 'softbank' => 'SoftBank', 'sonyericsson' => 'SonyEricsson', 'sph' => 'SPH', 'symbian' => 'Symbian', 'symbian os' => 'Symbian OS', 'symbianos' => 'SymbianOS', 'toshiba' => 'Toshiba', 'treo' => 'Treo', 'ts21i-10' => 'TS21i-10', 'up.browser' => 'UP.Browser', 'up.link' => 'UP.Link', 'uts' => 'UTS', 'vertu' => 'Vertu', 'vodafone' => 'Vodafone', 'wap' => 'WAP', 'willcome' => 'WILLCOME', 'windows ce' => 'Windows CE', 'windows.ce' => 'Windows.CE', 'winwap' => 'WinWAP', 'xda' => 'Xda', 'xoom' => 'Xoom', 'zte' => 'ZTE',
				'mobile' => 'Mobile', 'silk/' => 'Silk/'
			);

			$aViewsDeviceGrps = Gen::GetArrField( $sett, array( 'cache', 'viewsDeviceGrps' ), array() );
			foreach( $aViewsDeviceGrps as &$viewsDeviceGrp )
			{
				foreach( Gen::GetArrField( $viewsDeviceGrp, array( 'agents' ), array() ) as $iAgent => $agentExpr )
				{
					$agentExprCs = ($g_aUserAgentCaseSensitive[ $agentExpr ]??null);
					if( is_string( $agentExprCs ) )
						$viewsDeviceGrp[ 'agents' ][ $iAgent ] = $agentExprCs;
				}
			}
			unset( $viewsDeviceGrp );

			Gen::SetArrField( $sett, array( 'cache', 'viewsDeviceGrps' ), $aViewsDeviceGrps );
		}

		Gen::SetArrField( $sett, array( 'cache', 'useTimeoutClnForWpNonce' ), ( int )Gen::GetArrField( $sett, array( 'cache', 'useTimeoutClnForWpNonce' ), false ) );

		if( count( Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom' ), array() ) ) > 7 )
		{
			$bCssRestore = true;
			foreach( Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom' ), array() ) as $id => $aCss )
			{
				$contCss = Gen::GetArrField( $aCss, array( 'data' ) );
				if( strlen( $contCss ) )
				{
					$bCssRestore = false;
					break;
				}
			}

			if( $bCssRestore )
			{
				$settDef = OnOptGetDef_Sett();

				foreach( Gen::GetArrField( $sett, array( 'contPr', 'css', 'custom' ), array() ) as $id => $aCss )
				{
					$contCssDef = Gen::GetArrField( $settDef, array( 'contPr', 'css', 'custom', $id, 'data' ), '' );
					if( strlen( $contCssDef ) )
						Gen::SetArrField( $sett, array( 'contPr', 'css', 'custom', $id, 'data' ), $contCssDef );
				}
			}
		}
	}

	if( $verFrom && $verFrom < 212 )
	{
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'font', 'inl', 'items', '+' ), 'isNonCritExcl & format:woff2:size < 1.5KB' );
		Gen::SetArrField( $sett, array( 'contPr', 'css', 'font', 'nonCritExcl', '+' ), 'family:elementskit & range:U+EB1B' );
	}

	return( $sett );
}

function OnOptReset_Sett()
{
	$sett = Plugin::SettGet();

	$hr = Gen::S_OK;
	$hr = Gen::HrAccom( $hr, CacheInitEnv( Plugin::SettGetGlobal(), $sett ) );

	return( $hr );
}

function _UpdTokensArr( &$a, $aItem )
{
	foreach( $aItem as $item => $action )
	{
		if( $action === true )
		{
			if( !in_array( $item, $a ) )
				$a[] = $item;
		}
		else if( is_integer( $action ) )
		{
			if( !in_array( $item, $a ) )
				array_splice( $a, $action, 0, array( $item ) );
		}
		else if( is_string( $action ) )
		{
			if( ( $i = array_search( $item, $a ) ) !== false )
				$a[ $i ] = $action;
		}
		else if( is_array( $action ) )
		{
			if( !in_array( $item, $a ) )
			{
				if( ( $i = array_search( $action[ 0 ], $a ) ) !== false )
					array_splice( $a, $i + $action[ 1 ], 0, array( $item ) );

			}
		}
	}
}

function Op_DepItems_MigrateFromOld( $dependItems )
{
	foreach( $dependItems as &$dependItem )
	{
		$dependItem = preg_replace( '`(^|\\W)IF:([^:]+):([^:]+)`',							'${1}@IF@${2}@${3}',					$dependItem );
		$dependItem = preg_replace( '`(^|\\W)terms:`',										'${1}@terms@',							$dependItem );
		$dependItem = preg_replace( '`(^|\\W)termsOfClass:([^:]+):([^:]+):([^:]+)`',		'${1}@termsOfClass@${2}@${3}@${4}',		$dependItem );
		$dependItem = preg_replace( '`(^|\\W)home($|\\W)`',									'${1}@home${2}',						$dependItem );
		$dependItem = preg_replace( '`(^|\\W)postsBase:`',									'${1}@postsBase@',						$dependItem );
		$dependItem = preg_replace( '`(^|\\W)posts:`',										'${1}@posts@',							$dependItem );
		$dependItem = preg_replace( '`(^|\\W)sitemapItems:`',								'${1}@sitemapItems@',					$dependItem );
	}

	return( $dependItems );
}

function OnFileValuesGetRootDir( $var = null )
{
	return( array( GetCacheDir() . '/s', $var !== null ? ( string )$var : GetSiteId() ) );
}

function OnAsyncTasksGetFile()
{
	return( GetCacheDir() . '/at' );
}

function OnAsyncTasksGetPushUrlFile( $bForceIdx = false )
{
	return( !$bForceIdx && Gen::GetArrField( Plugin::SettGetGlobal(), array( 'asyncUseCron' ), true ) ? 'wp-cron.php' : 'index.php' );
}

function OnAsyncTasksUseCmptNbr()
{
	return( Gen::GetArrField( Plugin::SettGetGlobal(), array( 'asyncUseCmptNbr' ), false ) );
}

function OnAsyncTasksSetNeededHdrs( $aSrv, $aHdr )
{
	CacheExt_Clear_CopyHdrs( $aSrv );
	return( array_merge( Net::GetRequestHeaders( $aSrv, true, false, CacheExt_Clear_CopyHdrsArr() ), $aHdr ) );
}

function OnAsyncTasksPushGetMode( $settGlob = null )
{
	if( $settGlob === null )
		$settGlob = Plugin::SettGetGlobal();
	return( Gen::GetArrField( $settGlob, array( 'asyncMode' ), '' ) );
}

function OnAsyncTasksMgrMaxRunTime( $settGlob = null )
{
	if( $settGlob === null )
		$settGlob = Plugin::SettGetGlobal();
	return( Gen::GetArrField( $settGlob, array( 'asyncMgrMaxRunTime' ), 0 ) );
}

function OnAsyncTasksPushReGetLauncher()
{
	return( Gen::GetArrField( Plugin::SettGetGlobal(), array( 'reLnch' ), '' ) );
}

function OnAsyncTasksPushReGetTmpDir()
{
	return( GetCacheDir() . '/tmp' );
}

function OnExtToolsGetDir()
{
	return( GetCacheDir() . '/b' );
}

function OnOptGetDef_Sett()
{
	return( array(

		'cache' => array(
			'enable' => true,

			'normAgent' => true,
			'chkNotMdfSince' => false,
			'cntLen' => true,
			'opAgentPostpone' => true,

			'srv' => null,
			'srvClr' => true,
			'srvUpd' => false,
			'srvUpdTimeout' => 5,
			'sucuri' => array(
				'apiKey' => '',
				'apiSecret' => '',
			),
			'cloudflare' => array(
				'zoneId' => '',
				'auth' => 'key',
				'email' => '',
				'apiKey' => '',
				'apiToken' => '',
				'urlByPrfx' => true,
				'cache' => false,
			),
			'nginx' => array(
				'method'=> '3rdp',
				'url' => '',
				'urlAll' => '',
				'fastCgiDir' => '',
				'fastCgiLevels' => '1:2',
			),

			'cron' => false,
			'forceAdvCache' => false,

			'lazyInv' => false,
			'lazyInvInitTmp' => true,
			'lazyInvForcedTmp' => true,
			'lazyInvTmp' => true,
			'fastTmpOpt' => true,
			'lazyInvFr' => true,

			'updPost' => true,
			'updPostDelay' => 0,
			'updPostOp' => 0,
			'updPostDeps' => array(
				'@home',
				'@post@{ID}:@PROC@NO:@pageNums@3,*',
				'@post@{ID}:@PROC@NO:@commentPageNums@3,*',
				'@postsBase@{post_type}:<|@PROC@NO:@pageNums@3,*|@PROC@NO:@commentPageNums@3,*>',
				'@PROC@NO:@terms@*@{ID}:<|@pageNums@3,*|@commentPageNums@3,*>',
				'@PROC@NO:@author@{post_author}',
			),
			'updPostMeta' => false,
			'updPostMetaExcl' => array(
				'!@^_stock$@ & !@^_stock_status$@ & !@^_low_stock_amount$@ & !@_price@',

			),

			'updGlobs' => array(
				'op' => 0,

				'terms' => array(
					'enable' => false,
					'deps' => array( 'category', 'product_cat', 'course_cat' ),
				),

				'menu' => array(
					'enable' => false,
				),

				'tpl' => array(
					'enable' => false,
				),

				'elmntrTpl' => array(
					'enable' => false,
				),

				'tblPrss' => array(
					'enable' => false,
				),

				'flntFrm' => array(
					'enable' => false,
				),
			),

			'updAllDeps' => array(
				'@home',
				'@postsViewable:<|@pageNums|@commentPageNums>',
				'@termsOfClass@categories',
			),

			'updSche' => array(
				'def' => array(
					'enable' => false,
					'op' => 0,
					'prior' => 7,
					'period' => 24,
					'periodN' => 1,
					'times' => array(
						array(
							'm' => 0,
							'tm' => 0,
						)
					),
					'deps' => array(
						'@home',
					),
				),
			),

			'updByInit' => true,
			'updByTimeout' => true,

			'maxProc' => 1,
			'procInterval' => 5,
			'procIntervalShort' => 1,
			'procMemLim' => 2048,
			'procTmLim' => 570,
			'procWorkInt' => 0.5,
			'procPauseInt' => 0.5,

			'procEngn' => 1,
			'procEngnRmt' => array(
				'preFetchObjSzMax' => 512 * 1024,
			),

			'autoProc' => true,

			'timeout' => 60 * 24 * 60,
			'timeoutFr' => 60,
			'timeoutCln' => 182 * 24 * 60,
			'timeoutFrCln' => 60 * 60,
			'ctxTimeoutCln' => 1 * 24 * 60,
			'extObjTimeoutCln' => 0 * 1 * 60,
			'autoClnPeriod' => 1 * 24 * 60,
			'useTimeoutClnForWpNonce' => 2,

			'encs' => array( '', 'gzip', 'deflate', 'compress' ),
			'dataCompr' => array( 'deflate' ),
			'dataLvl' => array( 1, 2 ),
			'useDataComprAssets' => true,

			'chunks' => array(
				'enable' => true,
				'js' => true,
				'css' => true,
				'seps' => array(

				),
			),

			'urisExcl' => array(
				'/checkout/',
				'@sitemap@',

				'@(?:^|/)page/@',
				'@/\\d+/$@',
			),
			'exclAgents' => array(
				'printfriendly',
			),
			'exclCookies' => array(),

			'exclArgsAll' => true,
			'exclArgs' => array(
				'aiosp_sitemap_path',
				'aiosp_sitemap_page',
				'xml_sitemap',
				'seopress_sitemap',
				'seopress_news',
				'seopress_video',
				'seopress_cpt',
				'seopress_paged',
				'sitemap',
				'sitemap_n',
				'elementor-preview',
				'wc-ajax',
			),

			'skipArgsEnable' => false,
			'skipArgsAll' => false,
			'skipArgs' => array( 'redirect_to', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid', 'story_fbid', 'mibextid', 'gclid', 'wbraid', 'gbraid', 'gad_campaignid', 'gad_source', '_ga', 'yclid', 'srsltid' ),

			'exclConts' => array(
				'.//*[@id="wpadminbar"]',
				'.//body[contains(concat(" ",normalize-space(@class)," ")," theme-woodmart ")][contains(concat(" ",normalize-space(@class)," ")," seraph-accel-view-cmn ")]//*[contains(concat(" ",normalize-space(@class)," ")," whb-general-header-inner ")][count(./*[contains(concat(" ",normalize-space(@class)," ")," whb-visible-lg ")]) = 0]',
				'.//body[contains(concat(" ",normalize-space(@class)," ")," wpc_is_filter_request ")]',
			),

			'hdrs' => array(
				'@^Set-Cookie\\s*:\\s*wordpress_test_cookie\\s*=@i',
				'@^X-XSS-Protection\\s*:@i',
				'@^X-Frame-Options\\s*:@i',
				'@^X-Robots-Tag\\s*:@i',
				'@^Content-Security-Policy\\s*:@i',
				'@^Strict-Transport-Security\\s*:@i',
				'@^Referrer-Policy\\s*:@i',
				'@^Feature-Policy\\s*:@i',
				'@^Permissions-Policy\\s*:@i',
				'@^Cf-Edge-Cache\\s*:@i',
				'@^Ec-Cdn-@i',

			),

			'views' => true,
			'viewsDeviceGrps' => array(

				array(
					'enable' => false,
					'name' => '',
					'id' => 'mobilehighres',
					'agents' => array( 'Android', 'Bada', 'Incognito',  'Maemo', 'Mobi', 'Opera Mini', 'S8000', 'Series60', 'UCBrowser', 'UCWEB', 'WebMate', 'webOS', ),
				),

				array(
					'enable' => false,
					'name' => '',
					'id' => 'mobilelowres',
					'agents' => array( '240x320', '2.0 MMP', '@\\bPPC\\b@', 'Alcatel', 'Amoi', 'ASUS', 'AU-MIC', 'Audiovox', 'AvantGo', 'BenQ', 'Bird', 'BlackBerry', 'Blazer', 'CDM', 'CellPhone', 'Danger', 'DDIPOCKET', 'DoCoMo', 'Dopod', 'Elaine/3.0', 'Ericsson', 'EudoraWeb', 'Fly', 'Haier', 'Hiptop', 'HP.iPAQ', 'HTC', 'Huawei', 'i-mobile', 'IEMobile', 'IEMobile/7', 'IEMobile/9', 'J-PHONE', 'KDDI', 'Konka', 'KWC', 'Kyocera/WX310K', 'Lenovo', 'LG', 'LG/U990', 'LGE VX', 'MIDP', 'MIDP-2.0', 'MMEF20', 'MMP', 'MobilePhone', 'MOT-V', 'Motorola', 'MSIE 10.0', 'NetFront', 'Newgen', 'NEWT', 'Nintendo DS', 'Nintendo Wii', 'Nitro', 'Nokia', 'Novarra', 'O2', 'OpenWeb', 'Opera Mobi', 'Opera.Mobi', 'P160U', 'Palm', 'Panasonic', 'Pantech', 'PDXGW', 'PG', 'Philips', 'Phone', 'PlayBook', 'PlayStation Portable', 'portalmmm', 'ProxiNet', 'PSP', 'Qtek', 'Sagem', 'Samsung', 'Sanyo', 'SCH', 'SCH-I800', 'SEC', 'Sendo', 'SGH', 'Sharp', 'SHARP-TQ-GX10', 'Small', 'Smartphone', 'SoftBank', 'SonyEricsson', 'SPH', 'Symbian', 'Symbian OS', 'SymbianOS', 'Toshiba', 'Treo', 'TS21i-10', 'UP.Browser', 'UP.Link', 'UTS', 'Vertu', 'Vodafone', 'WAP', 'WILLCOME', 'Windows CE', 'Windows.CE', 'WinWAP', 'Xda', 'Xoom', 'ZTE', ),
				),

				array(
					'enable' => false,
					'name' => '',
					'id' => 'mobile',
					'agents' => array( 'Mobile', 'Android', 'Silk/',  'BlackBerry', 'Opera Mini', 'Opera Mobi', ),
				),
			),

			'viewsGeo' => array(
				'enable' => false,
			),

			'viewsCompatGrps' => array(
				array(
					'enable' => true,
					'id' => 'c',
					'agents' => array(
						'@\\Wmsie \\d+\\.\\d+\\W@i',
						'@\\Wtrident/\\d+\\.\\d+\\W@i',
						'@\\Wyandexmetrika/\\d+\\.\\d+\\W@i',
						'@\\Wgoogleadsenseinfeed\\W@i',
						'!@\\WChrome/\\d+\\W@i & @(?:\\W|^)Safari/([\\d\\.]+)(?:\\W|$)@i < 603.3.8',
						'!@\\WChrome/\\d+\\W@i & @\\sMac\\sOS\\sX\\s([\\d\\_]+)@i < 10.12.6',
					),
				),

				array(
					'enable' => false,
					'id' => 'cm',
					'agents' => array(
						'@\\Wbingbot/\\d+\\.\\d+\\W@',
					),
				),
			),

			'viewsGrps' => array(
				array(
					'enable' => true,
					'name' => 'AMP',
					'cookies' => array(),
					'args' => array( 'amp', ),
				),

				array(
					'enable' => true,
					'name' => 'WPML',
					'cookies' => array( 'wp_wcml_currency', 'wcml_client_currency', ),
					'args' => array( 'lang', ),
				),

				array(
					'enable' => true,
					'name' => 'WPtouch',
					'cookies' => array( 'wptouch-pro-cache-state', 'wptouch-pro-view', ),
					'args' => array(),
				),

				array(
					'enable' => true,
					'name' => 'VillaTheme WooCommerce Multi Currency',
					'cookies' => array( 'wmc_current_currency' ),
				),

				array(
					'enable' => true,
					'name' => 'YITH Multi Currency Switcher for WooCommerce',
					'cookies' => array( 'yith_wcmcs_currency' ),
				),

				array(
					'enable' => true,
					'name' => 'Aelia Currency Switcher',
					'cookies' => array( 'aelia_cs_selected_currency' ),
				),

				array(
					'enable' => true,
					'name' => 'FOX - Currency Switcher',
					'cookies' => array( '@^wccs_changed_currency$@' ),
				),

				array(
					'enable' => false,
					'name' => 'GDPR Cookie Consent',
					'cookies' => array( 'viewed_cookie_policy', 'cli_user_preference' ),
				),

				array(
					'enable' => true,
					'name' => 'Pixelmate Cookie Banner',
					'cookies' => array( 'pixelmate' ),
				),

				array(
					'enable' => true,
					'name' => 'OneCom Cookie Banner',
					'cookies' => array( 'onecom_cookie_consent' ),
				),

				array(
					'enable' => true,
					'name' => 'us_cookie_notice',
					'cookies' => array( 'us_cookie_notice_accepted' ),
				),

				array(
					'enable' => true,
					'name' => 'Transcy',
					'cookies' => array( 'transcy_' ),
				),

				array(
					'enable' => true,
					'name' => 'WP Legal Pages',
					'cookies' => array( 'wplegalpages-' ),
				),
			),

			'ctx' => false,
			'ctxSkip' => false,
			'ctxSessSep' => true,
			'ctxContPr' => true,
			'ctxCliRefresh' => true,
			'ctxLazyInv' => false,
			'ctxGrps' => array(
				'common' => array(
					'enable' => true,
					'name' => 'Common',
					'cookies' => array(
						'wp-postpass_',
						'comment_author_',
						'sc_commented_posts',
					),
					'args' => array(
						'key',
					),

					'tables' => array(

					),
				),

				'wordpress-social-login' => array(
					'enable' => true,
					'name' => 'Social Login',
					'args' => array(
						'action',
					),
				),

				'theme_woodmart' => array(
					'enable' => true,
					'name' => 'WoodMart Theme',
					'cookies' => array(
						'woodmart_wishlist_products',
						'woodmart_compare_list',
					),
				),

				'jet-cw' => array(
					'enable' => true,
					'name' => 'Jet',
					'cookies' => array(
						'jet-wish-list',
						'jet-compare-list',
					),
				),

				'woocommerce' => array(
					'enable' => true,
					'name' => 'WooCommerce',
					'cookies' => array(
						'woocommerce_cart_hash',
						'wp_woocommerce_session_',
						'yith_wcwl_session_',
					),

					'args' => array(
						'add-to-cart',
						'remove_item',
						'removed_item',
						'undo_item',
						'update_cart',
						'proceed',
						'order_again',
						'apply_coupon',
						'remove_coupon',
					),

					'tables' => array(

					),
				),

				'easy-digital-downloads' => array(
					'enable' => false,
					'name' => 'Easy Digital Downloads',
					'cookies' => array(
						'@^edd_items_in_cart$@ > 0 & @^PHPSESSID$@i',
					),
				),

				'lifterlms' => array(
					'enable' => false,
					'name' => 'LMS by LifterLMS',

					'tables' => array(

					),
				),

				'wp-recall' => array(
					'enable' => false,
					'name' => 'WP-Recall',

					'tables' => array(

					),
				),

				'cmsrush' => array(
					'enable' => true,
					'name' => 'CMS Rush',

					'cookies' => array(
						'cmsrush_',
					),
				),

				'cmsrush' => array(
					'enable' => true,
					'name' => 'YITH YWRAQ',

					'cookies' => array(
						'yith_ywraq_session_',
						'yith_ywraq_items_in_raq',
						'yith_ywraq_hash',
					),
				),
			),

			'data' => array(
				'items' => array(
				),
			),
		),

		'cacheBr' => array(
			'enable' => true,
			'timeout' => 365 * 24 * 60,
		),

		'cacheObj' => array(
			'enable' => false,
			'forceDropin' => false,
			'timeout' => 24 * 60 * 60,

			'groupsGlobal' => array(
				'blog-details',
				'blog-id-cache',
				'blog-lookup',
				'global-posts',
				'networks',
				'rss',
				'sites',
				'site-details',
				'site-lookup',
				'site-options',
				'site-transient',
				'users',
				'useremail',
				'userlogins',
				'usermeta',
				'user_meta',
				'userslugs',

				'blog_meta',
				'image_editor',
				'network-queries',
				'site-queries',
				'theme_files',
				'translation_files',
				'user-queries',
			),

			'groupsNonPersistent' => array(
				'comment',
				'counts',
				'plugins',
				'theme_json',
				'themes',
				'trp',
				'wc_session_id',
			),
		),

		'contPr' => array(
			'enable' => true,
			'normalize' => 1|2,

			'quotaGlob' => array( 'h' => array( 'c' => 600 ), 'd' => array( 'c' => 4000 ), 'm' => array( 'c' => 100000 ) ),

			'normUrl' => false,
			'normUrlMode' => 2,

			'min' => true,
			'cln' => array(
				'cmts' => true,
				'cmtsExcl' => array(
					'@^\\s*/?noindex\\s*$@i',
					'@\\[et-ajax\\]@i',
					'@^\\s*\\[if\\s@i',
					'@\\[endif\\]\\s*$@i',
					'@fwp-loop@i',

					'@data-map-zoom@i',

					'@react@i',
				),
				'items' => array(
					'.//img/@loading',
					'.//iframe/@loading',
					'.//link[@rel="preload"][@as="font"][not(self::node()[@data-seraph-accel-crit="1"])]',
					'.//link[@rel="modulepreload"][not(self::node()[@data-seraph-accel-crit="1"])]',
				),
			),
			'rpl' => array(
				'items' => array(
					array(
						'enable' => false,
						'descr' => 'Fetch Priority to High',
						'expr' => '@^<\\w+()@',
						'sel' => '',
						'data' => ' fetchpriority="high"'
					),
					array(
						'enable' => false,
						'descr' => 'DNS Prefetch',
						'expr' => '@<head(?:\\s[^>]*)?>()@',
						'data' => '<link rel="dns-prefetch" href="//fonts.gstatic.com">'
					),
					array(
						'enable' => true,
						'expr' => '@<link\\s+rel="stylesheet"[^>]+(consent-original-href-_)=[^>]+>@',
						'data' => 'href'
					),
					array(
						'enable' => true,
						'expr' => '@<body[^>]+(cm-manage-google-fonts)[^>]+>@',
						'data' => ''
					),
					array(
						'enable' => true,
						'expr' => '@\\sid=\\"nelio-ab-testing-main-js\\"@ & @<body[^>]+class="()@',
						'data' => 'nab-done '
					),
				),
			),

			'rc' => array(
				'thmFltsm' => true,
				'gglTrn' => true,
				'aksmtAs' => true,
				'advWooSrch' => true,
				'jetMblMnu' => true,
				'wpelLnk' => true,
				'cfTrnstl' => true,
				'tagGrpsShfflBx' => true,
				'g5Ere' => true,
				'elmntrTrx' => true,
				'thmXStr' => true,
				'wooPrdQnt' => true,
				'asClnTlk' => true,
				'chbsBkngFrm' => true,
				'jegElmntr' => true,
				'divi' => true,
				'pys' => true,
			),

			'lazy' => array(
				'items' => array(
				),
				'itemsExcl' => array(
				),
				'bjs' => true,
				'p' => false,
			),

			'fresh' => array(
				'smoothAppear' => true,
				'items' => array(

				),
				'itemsExclCln' => array(
					'.//style[starts-with(@id,"loop-dynamic-")]',
					'.//*[contains(@class,"jet-listing-dynamic")]//style',
				),
			),

			'earlyPaint' => true,

			'img' => array(
				'srcAddLm' => false,
				'sysFlt' => false,
				'inlSml' => true,
				'inlSmlSize' => 1024,
				'deinlLrg' => true,
				'deinlLrgSize' => 2048,
				'redirOwn' => false,
				'redirCacheAdapt' => false,

				'comprAsync' => false,
				'webp' => array(
					'enable' => true,
					'redir' => true,
					'prms' => array(
						'q' => Img::WEBP_QUALITY_DEF,
					),
				),
				'avif' => array(
					'enable' => false,
					'redir' => false,
					'prms' => array(
						'q' => Img::AVIF_QUALITY_DEF,
						's' => Img::AVIF_SPEED_DEF,
					),
				),
				'comprExcl' => array(
				),

				'szAdaptImg' => false,
				'szAdaptBg' => false,

				'szAdaptAsync' => false,
				'szAdaptOnDemand' => true,

				'szAdaptExcl' => array(

				),
				'szAdaptBgCxMin' => 0,
				'szAdaptDpr' => true,
				'szAdaptDprMin' => 100,
				'excl' => array(
					'.//svg[contains(concat(" ",normalize-space(@class)," ")," lottgen ")][contains(concat(" ",normalize-space(@class)," ")," js-lzl-ing ")]/image',
					'.//meta[@property]',
					'.//img[@uk-svg]',
					'.//img[@name="zsCaptchaImage"]',
					'.//img[contains(@src,"arttrk.com/pixel")]',
				),
				'lazy' => array(
					'setSize' => false,
					'load' => true,
					'own' => true,
					'smoothAppear' => true,
					'plchRast' => false,
					'del3rd' => true,
					'excl' => array(

					),
				),

				'cacheExt' => array(
					'imp:@\\.cdninstagram\\.com/@',
					'imp:@\\.googleusercontent\\.com/@',
					'@\\.ytimg\\.com/@',
					'@\\.vimeocdn\\.com/@',
				),
			),

			'frm' => array(
				'excl' => array(
					'ajs:.//*[contains(concat(" ",normalize-space(@class)," ")," wprm-recipe-video ")]/iframe',
					'ajs:.//iframe[contains(@src,"/maps")]',
					'ajs:.//iframe[contains(concat(" ",normalize-space(@class)," ")," rezdy ")]',
				),
				'lazy' => array(
					'enable' => true,
					'own' => true,
					'yt' => true,
					'vm' => true,
				),
			),

			'cp' => array(
				'elmntrBg' => true,
				'youTubeFeed' => true,
				'sldBdt' => true,
				'swBdt' => true,
				'vidJs' => true,
				'elmntrAni' => true,
				'elmntrSpltAni' => true,
				'elmntrTrxAni' => true,
				'elmntrBgSldshw' => true,
				'elmntrVids' => true,
				'qodefApprAni' => true,
				'prtThSkel' => true,
				'astrRsp' => true,
				'ntBlueThRspnsv' => true,
				'mdknThRspnsv' => true,
				'fltsmThBgFill' => true,
				'fltsmThAni' => true,
				'ukSldshw' => true,
				'ukBgImg' => true,
				'ukAni' => true,
				'ukGrid' => true,
				'ukModal' => true,
				'ukHghtVwp' => true,
				'ukNavBar' => true,
				'tmHdr' => true,
				'fusionBgVid' => true,
				'fsnEqHghtCols' => true,
				'fsnAni' => true,
				'thrvAni' => true,
				'phloxThRspnsv' => true,
				'phloxThAni' => true,
				'sldN2Ss' => false,
				'sldRev' => true,
				'sldRev_SmthLd' => true,
				'sldRev7' => true,
				'tdThumbCss' => true,
				'elmsKitImgCmp' => true,
				'elmsKitLott' => true,
				'haCrsl' => true,
				'jetCrsl' => true,
				'jetCrslPst' => true,
				'elmntrRspnsv' => true,
				'elmntrTabs' => true,
				'elmntrAccrdn' => true,
				'elmntrAdvTabs' => true,
				'elmntrNavMenu' => true,
				'elmntrPremNavMenu' => true,
				'elmntrPremScrl' => true,
				'elmntrPremTabs' => true,
				'elmntrPremCrsl' => true,
				'elmntrWdgtGal' => true,
				'elmntrWdgtImgCrsl' => true,
				'elmntrWdgtCntr' => true,
				'elmntrWdgtCntdwn' => true,
				'elmntrWdgtEaelCntdwn' => true,
				'elmntrWdgtTmFnfctCntr' => true,
				'elmntrSknSldshw' => true,
				'elmntrWdgtAvoShcs' => true,
				'elmntrWdgtLott' => true,
				'elmntrWdgtPrmLott' => true,
				'nktrLott' => true,
				'elmntrWdgtAniHdln' => true,
				'elmntrStck' => false,
				'elmntrShe' => false,
				'elmntrStrtch' => true,
				'elmntrStckHdr' => true,
				'xooelTabs' => true,
				'phtncThmb' => true,
				'jetMobMenu' => true,
				'jetLott' => true,
				'kpPsvStls' => true,
				'diviMv' => true,
				'diviSld' => true,
				'diviMvImg' => false,
				'diviMvText' => false,
				'diviMvSld' => false,
				'diviMvFwHdr' => true,
				'diviVidBox' => false,
				'diviVidBox2' => true,
				'diviVidBg' => true,
				'diviVidFr' => false,
				'diviDsmGal' => true,
				'diviLzStls' => true,
				'diviPrld' => true,
				'diviStck' => false,
				'diviAni' => true,
				'diviDataAni' => true,
				'diviHdr' => true,
				'diviCntdwnTmr' => true,
				'brcksAni' => true,
				'kdncThAni' => true,
				'scrlSeq' => true,
				'mkImgSrcSet' => true,
				'woodmartPrcFlt' => true,
				'wooPrcFlt' => true,
				'wbwPrdFlt' => true,
				'wooOuPrdGal' => true,
				'wooGsPrdGal' => true,
				'wooJs' => true,
				'wpStrs' => true,
				'txpTagGrps' => true,
				'eaelSmpMnu' => true,
				'wprAniTxt' => true,
				'wprTabs' => true,
				'wooTabs' => true,
				'suTabs' => true,
				'upbAni' => true,
				'upbBgImg' => true,
				'upbCntVid' => true,
				'ultRspnsv' => true,
				'ultVcHd' => true,
				'ultAni' => true,
				'the7Ani' => true,
				'the7MblHdr' => true,
				'sbThAni' => true,
				'esntlsThAni' => true,
				'beThAni' => true,
				'merimagBgImg' => true,
				'mdcrLdng' => true,
				'prmmprssLzStls' => true,
				'mnmgImg' => true,
				'tldBgImg' => true,
				'jqVide' => true,
				'jqSldNivo' => true,
				'wooSctrCntDwnTmr' => true,
				'strmtbUpcTmr' => true,
				'hrrCntDwnTmr' => true,
				'lottGen' => true,
				'sprflMenu' => true,
				'jqJpPlr' => true,
				'prstPlr' => true,
				'grnshftPbAosOnceAni' => true,
				'grnshftPbAosAni' => true,
				'wooPrdGall' => true,
				'wooPrdGallAstrThmbsHeight' => true,
				'wooPrdGallFltsmThmbs' => true,
				'wooPrdGallCrftThmbs' => true,
				'wooPrdGallBeThThmbs' => true,
				'wooNasaPrdGall' => true,
				'wooPrdGallSld' => true,
				'xstrThSwpr' => true,
				'vhcThCarFldGall' => true,
				'bdeSwpr' => true,
				'bdeTabs' => true,
				'btCntSld' => true,
				'btMenu' => true,
				'wcs' => true,
				'tpgbAni' => true,
				'cfEmailDecode' => false,
				'slckGen' => true,
				'swprGen' => true,

			),

			'js' => array(

				'groupCritSpec' => false,
				'groupNonCrit' => false,
				'groupTrC' => true,

				'groupExclMdls' => true,
				'groupExcls' => array(
					'src:@stripe@',

					'src:@\\.hsforms\\.net\\W@',
					'body:@window\\.hsFormsOnReady@',
					'body:@hbspt\\.forms\\.create@',

					'src:@//cdnjs\\.cloudflare\\.com/ajax/libs/bodymovin/[\\d\\.]+/lottie\\.@',
					'src:@/plugins/zippy-form/public/js/flatpickr\\.@',
					'id:@^wd-swiper-library-js@',
					'src:@\\Wtrustedshops\\.com\\W@',
					'body:@currentScript\\s*\\.\\s*getAttribute\\(\\s*\'data-gt-widget-id\'@',

					'src:@\\.cloudflare\\.com/turnstile/@',

					'id:@^e-sticky-js$@',

					'src:@\\.cookiebot\\.com@',
				),

				'min' => false,
				'minExcls' => array(
					'src:@stripe@',

					'src:@\\.hsforms\\.net\\W@',
					'body:@window\\.hsFormsOnReady@',
					'body:@hbspt\\.forms\\.create@',

					'src:@//cdnjs\\.cloudflare\\.com/ajax/libs/bodymovin/[\\d\\.]+/lottie\\.@',
					'src:@/plugins/zippy-form/public/js/flatpickr\\.@',
					'id:@^wd-swiper-library-js@',
					'src:@\\Wtrustedshops\\.com\\W@',
					'body:@currentScript\\s*\\.\\s*getAttribute\\(\\s*\'data-gt-widget-id\'@',

					'src:@\\.cloudflare\\.com/turnstile/@',

					'id:@^e-sticky-js$@',

					'src:@\\.cookiebot\\.com@',
				),
				'other' => array(
					'incl' => array(

					),
				),
				'cprRem' => false,
				'optLoad' => true,
				'cplxDelay' => false,
				'preLoadEarly' => false,
				'loadFast' => false,
				'prvntDblInit' => false,
				'aniDelay' => 1000,
				'scrlDelay' => 500,

				'clk' => array(
					'delay' => 250,

					'excl' => array(
						'.//*[contains(concat(" ",normalize-space(@class)," ")," cpel-switcher__lang ")]',
						'.//*[contains(concat(" ",normalize-space(@class)," ")," cpel-switcher__lang ")]//a',

						'.//*[contains(concat(" ",normalize-space(@class)," ")," n2-ss-slider ")]//*[contains(concat(" ",normalize-space(@class)," ")," nextend-arrow ")]',
						'.//*[contains(concat(" ",normalize-space(@class)," ")," n2-ss-slider ")]//*[contains(concat(" ",normalize-space(@class)," ")," n2-bullet ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," woocommerce-loop-product__link ")]',

						'ifExistsThenCssSel(.//script[@id="cookieyes"],".cky-btn")',

						'.//*[@data-map-zoom]',
					),

					'exclDef' => array(
						'.//a[@href="#"]',
						'.//a[@href="#link-popup"]',
						'.//a[@onclick]',

						'.//button',

						'.//*[starts-with(@href,"#elementor-action")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," mobile-menu ")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," elementor-button ")][not(self::node()[contains(concat(" ",normalize-space(@class)," ")," elementor-button-link ")])]',
						'.//a[@e-action-hash]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," elementor-toggle-title ")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," sby_video_thumbnail ")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," ui-tabs-anchor ")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," elementor-icon ")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," wd-open-popup ")]',
						'.//a[starts-with(@href,"#grve-")]',

						'.//a[starts-with(@href,"#")][contains(concat(" ",normalize-space(@class)," ")," infinite-mm-menu-button ")]',
						'.//*[contains(concat(" ",normalize-space(@class)," ")," elementor-swiper-button ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," jet-button__instance ")]',
						'.//*[contains(concat(" ",normalize-space(@class)," ")," jet-menu-item ")]/a[contains(concat(" ",normalize-space(@class)," ")," menu-link ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," ajax_add_to_cart ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," dt-mobile-menu-icon ")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," submit ")]',

						'.//a[@uk-toggle]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," woodmart-nav-link ")]',
						'.//*[contains(concat(" ",normalize-space(@class)," ")," wd-action-btn ")]/a',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," et_pb_video_play ")]',
						'.//*[contains(concat(" ",normalize-space(@class)," ")," et-menu ")]/li/a[starts-with(@href,"#")]',
						'.//a[contains(concat(" ",normalize-space(@class)," ")," et_pb_button ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," meanmenu-reveal ")]',

						'.//*[contains(concat(" ",normalize-space(@class)," ")," wpforms-icon-choices-item ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," wd-el-video-link ")]',

						'.//*[contains(concat(" ",normalize-space(@class)," ")," product-video-button ")]/a',

						'.//a[@data-fslightbox="gallery"]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," dvmm_button ")]',

						'click:.//div[@data-thumb]//a',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," searchOpen ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," bricks-button ")]',

						'.//img[contains(concat(" ",normalize-space(@class)," ")," swiper-slide-image ")]',

						'.//*[contains(concat(" ",normalize-space(@class)," ")," e-click ")]',

						'.//a[contains(concat(" ",normalize-space(@class)," ")," wd-load-more ")]',

						'click:.//presto-player | .//presto-player-js-lzl-ing || .//presto-playlist | .//presto-playlist-js-lzl-ing',

						'.//vehica-car-field-gallery',

						'.//*[contains(concat(" ",normalize-space(@class)," ")," woocommerce-product-gallery__wrapper ")]//a',
					),
				),

				'nonCrit' => array(
					'inl' => true,
					'int' => true,
					'ext' => true,
					'excl' => true,
					'items' => array(

						'body:@\\Wfunction\\s+et_core_page_resource_fallback\\W@',

						'body:@\\WTRINITY_TTS_WP_CONFIG\\W@',

						'id:@^spai_js$@',

						'src:@/depicter/@', 'body:@\\WDepicter\\W@',

						'src:@/plugins/(?:nextend-|)smart-slider@',
						'body:@(?:^|\\W)_N2\\s*\\.\\s*r\\s*\\(\\s*[\'"]documentReady[\'"]@',
						'body:@\\Wthis\\s*\\.\\s*_N2\\s*=\\s*this\\s*\\.\\s*_N2\\W@',

						'src:@\\.github\\.com@',

						'body:@window\\.jetMenuMobileWidgetRenderData@',

						'src:@\\.typekit\\.net@',
						'body:@\\WTypekit\\.load\\(@',

						'body:@\\Wdocument\\s*\\.\\s*querySelector\\s*\\(\\s*"\\.jdgm-rev-widg"\\s*\\)@',

						'src:@/gtranslate/@',
						'body:@window\\s*\\.\\s*gtranslateSettings\\s*=@',

						'src:@trustindex\\.io/assets/js/richsnippet@',

						'src:@web\\.cmp\\.usercentrics\\.eu/@',

						'id:@^zeroy-tailwind-@',

						'src:@/kit\\.fontawesome\\.com/@',

						'!src:@.+@ & body:@\\WCANVAS\\W@',
					),

					'timeout' => array(
						'enable' => true,
						'v' => 7500,
					),
				),

				'critSpec' => array(
					'timeout' => array(
						'enable' => true,
						'v' => 0,
					),

					'items' => array(

						'src:@\\.cookiebot\\.com@',

						'id:@^cookieyes$@',

						'id:@^cmplz-cookiebanner-js@',

						'src:@\\.elfsight\\.com/platform/@',

						'src:@\\.elfsight\\.com/platform/@',

						'src:@/gtranslate/@',
					),
				),

				'spec' => array(
					'timeout' => array(
						'enable' => false,
						'v' => 500,
					),

					'items' => array(

					),
				),
				'skipBad' => false,
				'skips' => array(),
			),

			'css' => array(
				'corrErr' => true,
				'group' => true,
				'groupCombine' => false,
				'groupNonCrit' => true,
				'groupNonCritCombine' => false,

				'groupFont' => true,
				'groupFontCombine' => true,
				'font' => array(
					'inl' => array(
						'enable' => true,
						'items' => array( 'isNonCritExcl & format:woff2:size < 1.5KB' ),
					),

					'delayNonCritWithJs' => false,
					'nonCritExcl' => array(
						'family:elementskit & range:U+EB1B',
					),

					'deinlLrg' => true,
					'deinlLrgSize' => 512,

					'optLoadNameExpr' => '',
				),

				'sepImp' => true,
				'min' => true,
				'optLoad' => true,
				'inlAsSrc' => false,
				'inlCrit' => true,
				'inlNonCrit' => false,
				'delayNonCritWithJs' => true,
				'bfrJs' => false,
				'nonCrit' => array(
					'auto' => true,
					'autoExcls' => array(

						'@depicter@',

						'@\\.n2-ss-@',

						'@\\.slick-dots@',

						'@\\.show-mobile-header@',

						'@\\.uk-modal@',
						'@\\.uk-first-column@',
						'@\\.uk-grid-margin@',
						'@\\.uk-grid-stack@',

						'@\\.et_pb_column@',

						'@#cr_floatingtrustbadge@',

						'@(?:^|\\s)br(?:$|[\\s\\.#\\[])@',

						'@(?:^|\\s)svg(?:$|[\\s\\.#\\[])@',

						'@\\.gt[\\-_]@',
					),
					'inl' => true,
					'int' => true,
					'ext' => true,
					'excl' => false,
					'items' => array(),
				),

				'fontOptLoad' => true,
				'fontOptLoadDisp' => 'swap',
				'fontCrit' => true,

				'skipBad' => true,
				'skips' => array(
					'id:@^reycore-critical-css$@',
				),

				'custom' => array(
					'0' => array( 'enable' => true, 'data' => '' ),

					'preloaders'	=> array( 'enable' => true,		'descr' => 'Preloaders',				'data' => "#pre-load, #preloader, #page_preloader, #page-preloader, #loader-wrapper, #royal_preloader, #loftloader-wrapper, #page-loading, #the7-body > #load, #loader, #loaded, #loader-container, #ocean-preloader,\r\n.rokka-loader, .page-preloader-cover, .apus-page-loading, .medizco-preloder, e-page-transition, .loadercontent, .shadepro-preloader-wrap, .tslg-screen, .page-preloader, .pre-loading, .preloader-outer, .page-loader, .martfury-preloader, body.theme-dotdigital > .preloader, .loader-wrap, .site-loader, .pix-page-loading-bg, .pix-loading-circ-path, .mesh-loader, .lqd-preloader-wrap, .rey-sitePreloader, .et-loader, .preloader-plus, .plwao-loader-wrap, .wcf-preloader {\r\n\tdisplay: none !important;\r\n}\r\n\r\nbody.royal_preloader {\r\n\tvisibility: hidden !important;\r\n}\r\n\r\n/*html body > :not(.preloader-plus) {\r\n\topacity: unset;\r\n}*/" ),

					'htmlGen'		=> array( 'enable' => true,		'descr' => 'Generic HTML',					'data' => "html, html.async-hide, body {\r\n\tdisplay: block !important;\r\n\topacity: 1 !important;\r\n\tvisibility: unset !important;\r\n}\r\n\r\nhtml body:is(.seraph-accel-js-lzl-ing, .seraph-accel-js-lzl-ing-ani) {\r\n\toverflow: auto !important;\r\n}" ),

					'jet-menu'		=> array( 'enable' => false,	'descr' => 'Jet Menu',					'data' => ".seraph-accel-js-lzl-ing ul.jet-menu > li[id^=jet-menu-item-] {\n\tdisplay: none!important;\n}" ),
					'jet-testimonials'		=> array( 'enable' => true,	'descr' => 'Jet Testimonials',	'data' => ".jet-testimonials__instance:not(.slick-initialized) .jet-testimonials__item {\r\n\tmax-width: 100%;\r\n}\r\n\r\n.jet-testimonials__instance:not(.slick-initialized) .jet-testimonials__item:nth-child(n+4) {\r\n\tdisplay: none !important;\r\n}" ),
					'xo-slider'		=> array( 'enable' => true,		'descr' => 'XO Slider',					'data' => ".xo-slider .slide-content {\n\tdisplay: unset!important;\n}" ),

					'jqSldNivo'	=> array( 'enable' => true,		'descr' => 'Nivo Slider for jQuery',	'data' => "body:is(.seraph-accel-js-lzl-ing, .seraph-accel-js-lzl-ing-ani) .nivo-caption {\r\n\topacity: 1 !important;\r\n}\r\n\r\n.nivo-caption {\r\n\tdisplay: none;\r\n}" ),

					'owl-carousel'	=> array( 'enable' => true,		'descr' => 'OWL Carousel',				'data' => ".owl-carousel:not(.wd-owl):not(.owl-loaded) {\r\n\tdisplay: block !important;\r\n\tvisibility: visible !important;\r\n}\r\n\r\n.owl-carousel:not(.wd-owl):not(.owl-loaded) > *:not(:first-child) {\r\n\tdisplay: none;\r\n}\r\n\r\n.owl-carousel:not(.wd-owl) .container.full-screen {\r\n\theight: 100vh;\r\n}" ),

					'ult-carousel'	=> array( 'enable' => true,		'descr' => 'Ultimate Carousel',			'data' => ".seraph-accel-js-lzl-ing .ult-carousel-wrapper {\n\tvisibility:initial!important;\n}\n\n.seraph-accel-js-lzl-ing .ult-carousel-wrapper .ult-item-wrap:not(:first-child) {\n\tdisplay:none;\n}" ),

					'bdt-slideshow'	=> array( 'enable' => true,		'descr' => 'Airtech Plumber Slider',	'data' => ".seraph-accel-js-lzl-ing .bdt-prime-slider-previous, .seraph-accel-js-lzl-ing .bdt-prime-slider-next {\r\n\tdisplay: none !important;\r\n}\r\n\r\n.seraph-accel-js-lzl-ing .bdt-post-slider-item:first-child {\r\n\tdisplay: unset !important;\r\n}" ),

					'n2-ss-slider'	=> array( 'enable' => false,		'descr' => 'Smart Slider',				'data' => "ss3-force-full-width, ss3-fullpage {\r\n\ttransform: none !important;\r\n\topacity: 1 !important;\r\n\twidth: var(--seraph-accel-client-width) !important;\r\n\tmargin-left: calc((100% - var(--seraph-accel-client-width)) / 2);\r\n}\r\n\r\nss3-fullpage {\r\n\theight: 100vh !important;\r\n}\r\n\r\nbody.seraph-accel-js-lzl-ing .n2-ss-align {\r\n\toverflow: visible !important;\r\n}\r\n\r\n.n2-ss-slider:not(.n2-ss-loaded):not([data-ss-carousel]) .n2-ss-slide-backgrounds [data-public-id][data-lzl-first=\"1\"],\r\n.n2-ss-slider:not(.n2-ss-loaded):not([data-ss-carousel]) [data-slide-public-id][data-lzl-first=\"1\"] {\r\n\ttransform: translate3d(0px, 0px, 0px) !important;\r\n}\r\n\r\n.n2-ss-slider:not(.n2-ss-loaded):not([data-ss-carousel]) .n2-ss-slide:not([data-slide-public-id][data-lzl-first=\"1\"]),\r\n.n2-ss-slider:not(.n2-ss-loaded) .n2-ss-layer.js-lzl-n-ing,\r\n.n2-ss-slider:not(.n2-ss-loaded):not([style*=ss-responsive-scale]) [data-responsiveposition],\r\n.n2-ss-slider:not(.n2-ss-loaded):not([style*=ss-responsive-scale]) [data-responsivesize],\r\n.n2-ss-slider.n2-ss-loaded .n2-ss-layer.js-lzl-ing {\r\n\tvisibility: hidden !important;\r\n}\r\n\r\n.n2-ss-slider:not(.n2-ss-loaded):not([data-ss-carousel]) [data-slide-public-id][data-lzl-first=\"1\"] .n2-ss-layers-container,\r\n.n2-ss-slider:not(.n2-ss-loaded):not([data-ss-carousel]) .n2-ss-slide-backgrounds [data-public-id][data-lzl-first=\"1\"],\r\n.n2-ss-slider:not(.n2-ss-loaded) .n2-ss-slider-controls-advanced {\r\n\topacity: 1 !important;\r\n}\r\n\r\n.n2-ss-slider[data-ss-carousel]:not(.n2-ss-loaded) .n2-ss-layers-container {\r\n\topacity: 1 !important;\r\n\tvisibility: visible !important;\r\n}\r\n\r\n.n2-ss-slider-pane {\r\n\topacity: 1 !important;\r\n\tanimation-name: none !important;\r\n\t--self-side-margin: auto !important;\r\n\t--slide-width: 100% !important;\r\n}\r\n\r\n/*.n2-ss-showcase-slides:not(.n2-ss-showcase-slides--ready) {\r\n\topacity: 1 !important;\r\n\ttransform: none !important;\r\n}*/" ),

					'wp-block-ultimate-post-slider'	=> array( 'enable' => true,		'descr' => 'Block Ultimate Post Slider',	'data' => "[class*=wp-block-ultimate-post-post-slider] .ultp-block-items-wrap:not(.slick-initialized) > .ultp-block-item:not(:first-child)\n{\n\tdisplay: none!important;\n}" ),

					'elementor-vis'		=> array( 'enable' => false, 'descr' => 'Elementor (visibility and animation)', 'data' => "body.seraph-accel-js-lzl-ing-ani .elementor-invisible {\r\n\tvisibility: visible !important;\r\n}\r\n\r\n.elementor-element[data-settings*=\"animation\\\"\"] {\r\n\tanimation-name: none !important;\r\n}" ),

					'elementor'		=> array( 'enable' => true, 'descr' => 'Elementor', 'data' => ".vc_row[data-vc-full-width] {\r\n\tposition: relative;\r\n\twidth: var(--seraph-accel-client-width) !important;\r\n}\r\n\r\nhtml:not([dir=rtl]) .vc_row[data-vc-full-width] {\r\n\tleft: calc((100% - var(--seraph-accel-client-width)) / 2) !important;\r\n\tmargin-left: 0 !important;\r\n}\r\n\r\nhtml[dir=rtl] .vc_row[data-vc-full-width] {\r\n\tright: calc((100% - var(--seraph-accel-client-width)) / 2) !important;\r\n\tmargin-right: 0 !important;\r\n}\r\n\r\n.vc_row.wpb_row[data-vc-full-width]:not([data-vc-stretch-content=\"true\"]), .vc_row.mpc-row[data-vc-full-width]:not([data-vc-stretch-content=\"true\"]) {\r\n\t--pdd: calc((var(--seraph-accel-client-width) - (100% + 2*15px)) / 2);\r\n\tpadding-left: var(--pdd) !important;\r\n\tpadding-right: var(--pdd) !important;\r\n}\r\n\r\n.elementor-top-section.elementor-section-stretched[data-settings*=\"section-stretched\"] {\r\n\twidth: var(--seraph-accel-client-width) !important;\r\n}\r\n\r\nhtml:not([dir=rtl]) .elementor-top-section.elementor-section-stretched[data-settings*=\"section-stretched\"] {\r\n\tleft: calc(-1 * var(--lzl-strtch-offs-x)) !important;\r\n}\r\n\r\nhtml[dir=rtl] .elementor-top-section.elementor-section-stretched[data-settings*=\"section-stretched\"] {\r\n\tright: calc(-1 * var(--lzl-strtch-offs-x)) !important;\r\n}\r\n\r\nbody.seraph-accel-js-lzl-ing-ani .elementor-headline-dynamic-text.elementor-headline-text-active {\r\n\topacity: 1;\r\n}" ),

					'et'			=> array( 'enable' => true,		'descr' => 'Divi',						'data' => ".et_animated:not(.et_pb_sticky_placeholder,.dani-lzl) {\r\n\topacity: 1 !important;\r\n}\r\n\r\n.et_pb_section_video_bg > video {\r\n\theight: 100%;\r\n}\r\n\r\n.et_pb_preload .et_pb_section_video_bg, .et_pb_preload > div {\r\n\tvisibility: visible !important;\r\n}\r\n\r\nbody .et_pb_gallery_grid .et_pb_gallery_item, body .et_pb_gallery .et_pb_gallery_item {\r\n\tdisplay: block !important;\r\n}\r\n\r\n/* Slider */\r\n/*.et_pb_slider:not([data-active-slide]) {\r\n\theight: 1px;\r\n}*/\r\n\r\n.et_pb_slider:not([data-active-slide]) .et_pb_slides,\r\n.et_pb_slider:not([data-active-slide]) .et_pb_slide:first-child,\r\n.et_pb_slider:not([data-active-slide]) .et_pb_slide:first-child .et_pb_container {\r\n\theight: 100%;\r\n}" ),

					'tag-div'		=> array( 'enable' => true,		'descr' => 'tagDiv',					'data' => "body.td-animation-stack-type0 .td-animation-stack .entry-thumb,\nbody.td-animation-stack-type0 .post img:not(.woocommerce-product-gallery img):not(.rs-pzimg),\nbody.td-animation-stack-type0 .td-animation-stack .td-lazy-img,\n.tdb_header_menu .tdb-menu-items-pulldown.tdb-menu-items-pulldown-inactive {\n\topacity: 1!important;\n}" ),
					'photonic-thumb'	=> array( 'enable' => true,		'descr' => 'Photonic Photo Gallery',	'data' => ".photonic-thumb,\r\n.photonic-thumb a img {\r\n\tdisplay: unset !important;\r\n}\r\n\r\n.photonic-loading {\r\n\tdisplay: none !important;\r\n}\r\n\r\n.photonic-stream * {\r\n\tanimation-name: none !important;\r\n}" ),
					'avia-slideshow'	=> array( 'enable' => true,		'descr' => 'Avia Slideshow',		'data' => ".avia-slideshow.av-default-height-applied .avia-slideshow-inner > li:first-child {\r\n\topacity: 1 !important;\r\n\tvisibility: visible !important;\r\n}\r\n" ),

					'rev-slider'		=> array( 'enable' => true,		'descr' => 'Revolution Slider',		'data' => "rs-module-wrap:has(rs-module[data-lzl-layout=\"fullwidth\"]), rs-module-wrap:has(rs-module[data-lzl-layout=\"fullscreen\"]), rs-fullwidth-wrap, rs-fullwidth-wrap > rs-module-wrap {\r\n\twidth: var(--seraph-accel-client-width) !important;\r\n\tleft: calc((100% - var(--seraph-accel-client-width)) / 2) !important;\r\n}\r\n\r\nrs-module[data-lzl-layout=\"fullscreen\"] {\r\n\theight: calc(var(--seraph-accel-dvh) - var(--lzl-rs-offs-y)) !important;\r\n}\r\n\r\nrs-module[data-lzl-layout=\"fullscreen\"].js-lzl-ing {\r\n\tmargin-top: calc(-1*var(--seraph-accel-dvh) + var(--lzl-rs-offs-y)) !important;\r\n}" ),

					'fusion-vis'		=> array( 'enable' => false,	'descr' => 'Fusion (visibility and animation)',					'data' => ".fusion-animated {\n\tvisibility: visible;\n}\n" ),
					'fusion-menu'		=> array( 'enable' => true,		'descr' => 'Fusion Menu',					'data' => ".fusion-menu-element-wrapper.loading {\n\topacity: 1;\n}\n\n@media (max-width: 1024px) {\n\t.fusion-menu-element-wrapper.loading .fusion-menu {\n\t\tdisplay: none;\n\t}\n\n\t.fusion-menu-element-wrapper.loading button {\n\t\tdisplay: block !important;\n\t}\n\n\t.fusion-menu-element-wrapper.loading {\n\t\tdisplay: flex;\n\t}\n}" ),
					'jnews'			=> array( 'enable' => true,		'descr' => 'JNews Theme',					'data' => ".thumbnail-container.animate-lazy > img {\n\topacity: 1!important;\n}" ),
					'grve'			=> array( 'enable' => true,		'descr' => 'GROVE Theme',					'data' => ".grve-bg-image {\r\n\topacity: 1 !important;\r\n}\r\n\r\nbody.seraph-accel-js-lzl-ing-ani .grve-animated-item {\r\n\tanimation-fill-mode: both;\r\n\tanimation-duration: .8s;\r\n}\r\n\r\nbody.seraph-accel-js-lzl-ing-ani .grve-fade-in-left {\r\n\tanimation-name: grve_fade_in_left;\r\n}\r\n\r\nbody.seraph-accel-js-lzl-ing-ani .grve-fade-in {\r\n\tanimation-name: grve_fade_in;\r\n}\r\n\r\nbody.seraph-accel-js-lzl-ing-ani .grve-fade-in-up {\r\n\tanimation-name: grve_fade_in_up;\r\n}\r\n" ),

					'wpb'			=> array( 'enable' => true,		'descr' => 'WPBakery',					'data' => ".upb_row_bg[data-bg-override=\"browser_size\"],\r\n.upb_row_bg[data-bg-override*=\"full\"],\r\n.ult-vc-seperator[data-full-width=\"true\"] {\r\n\twidth: var(--seraph-accel-client-width) !important;\r\n}\r\n\r\n.ult-vc-seperator[data-full-width=\"true\"] .ult-main-seperator-inner {\r\n\twidth: 100% !important;\r\n\tmargin-left: 0 !important;\r\n\tmargin-right: 0 !important;\r\n}\r\n\r\nhtml:not([dir=rtl]) .upb_row_bg[data-bg-override=\"browser_size\"],\r\nhtml:not([dir=rtl]) .upb_row_bg[data-bg-override*=\"full\"],\r\nhtml:not([dir=rtl]) .ult-vc-seperator[data-full-width=\"true\"] {\r\n\tmargin-left: calc((100% - var(--seraph-accel-client-width)) / 2) !important;\r\n\tleft: 0 !important;\r\n}\r\n\r\nhtml[dir=rtl] .upb_row_bg[data-bg-override=\"browser_size\"],\r\nhtml[dir=rtl] .upb_row_bg[data-bg-override*=\"full\"],\r\nhtml[dir=rtl] .ult-vc-seperator[data-full-width=\"true\"] {\r\n\tmargin-right: calc((100% - var(--seraph-accel-client-width)) / 2) !important;\r\n\tright: 0 !important;\r\n}" ),

					'tm'			=> array( 'enable' => true,		'descr' => 'Yoo Theme',					'data' => ".tm-header-placeholder {\r\n\theight: calc(1px*var(--uk-header-placeholder-cy));\r\n}\r\n" ),

					'packery'		=> array( 'enable' => true,		'descr' => 'Packery',					'data' => "[data-packery-options].row.row-grid > .col:not([style*=\"position\"]),\r\n[data-packery-options].row.row-masonry > .col:not([style*=\"position\"]) {\r\n\tfloat: unset;\r\n\tdisplay: inline-block !important;\r\n\tvertical-align: top;\r\n}" ),

					'theme-xstore'		=> array( 'enable' => true,		'descr' => 'XStore theme',		'data' => "body.wp-theme-xstore.elementor-default:not([data-elementor-device-mode]) {\r\n\t--etheme-element-loading-opacity: 1;\r\n\t--etheme-element-loading-visibility:visible;\r\n\t--etheme-element-loader-display:none;\r\n}" ),

					'theme-bt'		=> array( 'enable' => true,		'descr' => 'BoldThemes',		'data' => "body:is(.seraph-accel-js-lzl-ing, .seraph-accel-js-lzl-ing-ani) .bt_bb_animation_fade_in {\r\n\topacity: 1;\r\n}\r\n\r\nbody:is(.seraph-accel-js-lzl-ing, .seraph-accel-js-lzl-ing-ani) .btSearch .btSearchInner.gutter {\r\n\tdisplay: none;\r\n}" ),

					'cookie-law-info'		=> array( 'enable' => true,		'descr' => 'CookieYes',					'data' => ".cky-consent-container.cky-hide ~ .cky-consent-container {\r\n\tdisplay: none;\r\n}" ),
				),
			),

			'cdn' => array(

				'items' => array(
					array(
						'enable' => true,
						'sa' => true,
						'addr' => '',
						'types' => array( 'js', 'css', 'less', 'gif', 'jpeg', 'jpg', 'bmp', 'png', 'svg', 'webp', 'avif', 'eot', 'aac', 'mp3', 'mp4', 'ogg', 'pdf', 'docx', 'otf', 'ttf', 'woff', 'woff2' ),
						'uris' => array( 'wp-content', 'wp-includes' ),
						'urisExcl' => array(),
					),
				),
			),

			'grps' => array(

				'items' => array(

					'home' => array(
						'enable' => 0,
						'name' => 'Home',
						'urisIncl' => array(),
						'argsIncl' => array(),
						'patterns' => array( './/body[contains(concat(" ",normalize-space(@class)," ")," home ")]' ),
						'views' => array(),
						'sklExcl' => array(),
						'contPr' => array(
							'enable' => true,
							'jsOvr' => true,
							'js' => array(
								'optLoad' => true,
								'nonCrit' => array( 'timeout' => array( 'enable' => false, 'v' => 0 ), 'inl' => true, 'int' => true, 'ext' => true, 'excl' => true, 'items' => array(), ),
								'spec' => array( 'timeout' => array( 'enable' => false, 'v' => 7500, ) ),
							),
							'jsNonCritScopeOvr' => false,
							'cssOvr'=> false,
							'css'=> array( 'nonCrit'=> array( 'auto'=> false ) ),
						)
					),

					'@a' => array(
						'enable' => 2,
						'name' => 'Common (advanced)',
						'urisIncl' => array(),
						'argsIncl' => array(),
						'patterns' => array(
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(page)\\s@")][match(concat(" ",normalize-space(@class)," "),"@\\s(parent)-pageid-(\\d+)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(page)\\s@")][match(concat(" ",normalize-space(@class)," "),"@\\spage-id-(\\d+)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(single)\\s@")][match(concat(" ",normalize-space(@class)," "),"@\\ssingle-([\\w\\-]+)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(archive)\\s@")][match(concat(" ",normalize-space(@class)," "),"@\\s(post)-type-archive-([\\w\\-]+)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(archive)\\s@")][match(concat(" ",normalize-space(@class)," "),"@\\s(tax)-([\\w\\-]+)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(archive)\\s@")][match(concat(" ",normalize-space(@class)," "),"@\\s(tag)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(archive)\\s@")][match(concat(" ",normalize-space(@class)," "),"@\\s(date)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(home)\\s@")]',
							'.//body[match(concat(" ",normalize-space(@class)," "),"@\\s(blog)\\s@")]',
						),
						'views' => array(),

						'sklSrch' => 'a',

						'sklExcl' => array(

							'.//script', './/style', './/link', './/head',
							'.//br', './/svg//*',

						),

						'sklCssSelExcl' => array(
							"r=pslg:@\\.(?:[\\-\\w]+[\\-\\_]|)((?'POST_SLUG'))[\\-\\_\\W]@i",
							"@#([\\w\\-\\%]+)@",

							"@\\.(?:[\\-\\w]+[\\-\\_]|)(?:category|categories|tag|term|comment-author|(?'ENUM_TAXONOMIES_NOTBUILTIN'))[\\-\\_]([\\w\\-]+)@i",
							"r=txnm:@\\.(?:[\\-\\w]+[\\-\\_]|)(category|(?'ENUM_TAXONOMIES_NOTBUILTIN'))[\\-\\_\\W]@i",
							"@\\.(?:[\\-\\w]+[\\-\\_]|)(?:post|page|attachment|(?'ENUM_POSTTYPES_NOTBUILTINVIEWABLESPEC'))[\\-\\_]([\\w\\-]+)@i",

							"@[^[:alnum:]]eb-(?:row|column|text|accordion(?:-item|))-([[:alnum:]]+)[^[:alnum:]\\-_]@i",

							"@[\\.#][\\w\\-\\:\\@\\\\]*[\\-_]([\\da-f]+)[\\W_]@i",

						),
					),

					'@' => array(
						'enable' => 2,
						'name' => 'Common',
						'urisIncl' => array(),
						'argsIncl' => array(),
						'patterns' => array(),
						'views' => array(),

						'sklSrch' => true,

						'sklExcl' => array(

							'.//script', './/style', './/link', './/head',
							'.//br',
							'.//svg[@width="0"][@height="0"]',
						),

						'sklCssSelExcl' => array(
							'@\\.(?:product_cat|product_tag|category|tag|term|pa|woocommerce-product-attributes-item--attribute|comment-author)[\\-_]([\\w\\-]+)@i',
							'@[\\.#][\\w\\-]*[\\-_]([\\da-f]+)[\\W_]@i',
						),
					),

					'desktop' => array(
						'enable' => 0,
						'name' => 'Desktop',
						'urisIncl' => array(),
						'argsIncl' => array(),
						'patterns' => array(),
						'views' => array( 'cmn' ),
						'sklSrch' => false,
						'sklExcl' => array(),
						'sklCssSelExcl' => array(),
						'contPr' => array(
							'enable' => true,
							'jsOvr' => true,
							'js' => array(
								'optLoad' => true,
								'nonCrit' => array( 'timeout' => array( 'enable' => true, 'v' => 7500 ), 'inl' => true, 'int' => true, 'ext' => true, 'excl' => true, 'items' => array(), ),
								'spec' => array( 'timeout' => array( 'enable' => false, 'v' => 7500, ) ),
							),
							'jsNonCritScopeOvr' => false,
							'cssOvr'=> false,
							'css'=> array( 'nonCrit'=> array( 'auto'=> false ) ),
						)
					),

				),
			),
		),

		'bots' => array(
			'agents' => array(
				'@\\Wcompatible\\W@i',
				'facebookexternalhit',
				'go-http-client',
				'google-adwords-instant',
				'adsbot-google',
				'googlebot',
				'googleyoutube',
				'ioncrawl',
				'chrome-lighthouse',
				'gtmetrix',
				'rankmathapi',
				'validator.w3.org',
				'zoominfobot',
				'freshpingbot',
				'wordpress/',
				'applebot/',
				'python-requests/',
				'slackbot',
				'uptimemonitor',
				'crawler_eb',
				'@\\s+web\\s+spider\\W@i',
				'dnbcrawler',
				'stormcrawler',
				'@df\\s+bot@',
				'webprosbot',
				'researchoftheweb',
				'siteanalyzerbot',
				'@2ip\\s+bot@',
				'ahrefs',
				'mj12bot',
				'bsbot',
				'okhttp',
				'phxbot',
				'sansanbot',
				'scrapy',
				'researchscan',
			),
		),

		'test' => array(
			'optDelay' => false,
			'optDelayTimeout' => 15000,
			'contDelay' => false,
			'contDelayTimeout' => 5000,
			'contExtra' => false,
			'contExtraSize' => 0x80000,
		),

		'hdrTrace' => true,
		'debugInfo' => false,
		'debug' => false,
		'emojiIcons' => true,

		'log' => false,
		'logScope' => array(
			'upd' => false,
			'srvClr' => false,
			'request' => false,
			'requestSkipped' => true,
			'requestSkippedAdmin' => true,
			'requestBots' => true,
		),

		'asyncUseCron' => true,
		'asyncMode' => '',
		'asyncUseCmptNbr' => false,
		'asyncSmpOpt' => true,
		'asyncMgrMaxRunTime' => 0,
	) );
}

function GetSiteId( $site = null )
{
	if( !Wp::IsMultisite() )
		return( 'm' );

	if( !$site )
	{
		$site = get_current_site();
		$site = new AnyObj( array( 'blog_id' => get_current_blog_id(), 'site_id' => $site -> site_id ) );
	}

	if( defined( 'SITE_ID_CURRENT_SITE' ) && defined( 'BLOG_ID_CURRENT_SITE' ) && $site -> blog_id == BLOG_ID_CURRENT_SITE && $site -> site_id == SITE_ID_CURRENT_SITE )
		return( 'm' );

	return( '' . $site -> site_id . '_' . $site -> blog_id );
}

function GetBlogIdFromSiteId( $siteId )
{
	if( $siteId === 'm' )
		return( null );

	$nPos = strpos( $siteId, '_' );
	if( $nPos === false )
		return( false );

	return( ( int )substr( $siteId, $nPos + 1 ) );
}

function GetCacheDir()
{
	return( defined( 'SERAPH_ACCEL_CACHE_DIR' ) ? SERAPH_ACCEL_CACHE_DIR : ( WP_CONTENT_DIR . '/cache/seraphinite-accelerator' ) );
}

function GetCacheDataDir( $siteCacheRootPath )
{
	return( $siteCacheRootPath . '/d' );
}

function GetCacheViewsDir( $siteCacheRootPath, $siteSubId = null )
{
	$siteCacheRootPath .= '/v';
	if( $siteSubId )
		$siteCacheRootPath .= '-' . $siteSubId;
	return( $siteCacheRootPath );
}

function GetSalt()
{
	if( defined( 'SERAPH_ACCEL_SALT' ) )
		return( SERAPH_ACCEL_SALT );
	if( defined( 'NONCE_SALT' ) )
		return( NONCE_SALT );
	return( '' );
}

function _GetCacheCurUserSessionHash( $sessionId, $userSessionId, $userId, $expiration )
{
	return( hash_hmac( function_exists( 'hash' ) ? 'sha256' : 'sha1', $sessionId . $userSessionId . $userId . $expiration, AUTH_KEY ) );
}

function GetCacheCurUserSession( $siteId, $defForce = false )
{
	$sessInfoDef = array( 'userId' => '0' );

	if( $defForce )
		return( $sessInfoDef );

	global $seraph_accel_g_sessInfo;

	if( is_array( $seraph_accel_g_sessInfo ) )
		return( $seraph_accel_g_sessInfo );

	$secure = is_ssl();

	$cookieName = ( $secure ? '__Secure-' : '' ) . 'wp_seraph_accel_sess_' . $siteId;
	$cookie = Gen::SanitizeTextData( ($_COOKIE[ $cookieName ]??null) );
	if( empty( $cookie ) && $secure )
	{
		$cookieName = 'wp_seraph_accel_sess_' . $siteId;
		$cookie = Gen::SanitizeTextData( ($_COOKIE[ $cookieName ]??null) );
	}

	if( empty( $cookie ) )
	{

		return( $seraph_accel_g_sessInfo = $sessInfoDef );
	}

	$cookie_elements = explode( '|', $cookie );
	if( count( $cookie_elements ) !== 5 )
	{

		return( $seraph_accel_g_sessInfo = $sessInfoDef );
	}

	list( $userSessionId, $sessionId, $userId, $expiration, $hmac ) = $cookie_elements;

	if( $expiration && time() > $expiration )
	{

		return( $seraph_accel_g_sessInfo = $sessInfoDef );
	}

	$hmacCheck = _GetCacheCurUserSessionHash( $sessionId, $userSessionId, $userId, $expiration );
	if( $hmac !== $hmacCheck )
	{

		return( $seraph_accel_g_sessInfo = $sessInfoDef );
	}

	return( $seraph_accel_g_sessInfo = array( 'sessId' => $sessionId, 'userSessId' => $userSessionId, 'userId' => $userId, 'expiration' => $expiration ) );
}

function ShouldCurUserSessionExist()
{
	foreach( $_COOKIE as $cookKey => $cookVal )
	{
		if( strpos( $cookKey, 'wordpress_logged_in_' ) === 0 )
			return( true );

	}

	return( false );
}

function SetCacheCurUserSession( $siteId, $sessionId, $userSessionId, $userId, $expiration )
{
	if( headers_sent() )
		return;

	global $seraph_accel_g_sessInfo;

	$hmac = _GetCacheCurUserSessionHash( $sessionId, $userSessionId, $userId, $expiration );
	$secure = is_ssl();
	Net::SetCookie( ( $secure ? '__Secure-' : '' ) . 'wp_seraph_accel_sess_' . $siteId, $userSessionId . '|' . $sessionId . '|' . $userId . '|' . $expiration . '|' . $hmac, array( 'expires' => Gen::GetCurRequestTime() + YEAR_IN_SECONDS, 'path' => COOKIEPATH, 'domain' => COOKIE_DOMAIN, 'secure' => $secure, 'httponly' => true, 'samesite' => 'Strict' ) );

	$seraph_accel_g_sessInfo = array( 'sessId' => $sessionId, 'userSessId' => $userSessionId, 'userId' => $userId, 'expiration' => $expiration );
}

function _GetDataFileComprExt( $compr, $composite = true )
{

	switch( $compr )
	{
	case 'deflate':
		return( $composite ? '.deflu' : '.gz' );

	case 'brotli':

		return( '.br' );
	}

	return( '' );
}

function _GetDataFileEncExt( $encoding, $composite = true )
{

	switch( $encoding )
	{
	case 'gzip':
	case 'deflate':
	case 'compress':
		return( $composite ? '.deflu' : '.gz' );

	case 'br':

		return( '.br' );
	}

	return( '' );
}

function GetCacheCh( $oiCi, $binary = false )
{
	$res = Gen::GetFileName( $oiCi, true );
	return( $binary ? hex2bin( $res ) : $res );
}

function GetCacheCos( $oiCi )
{
	return( @intval( Gen::GetFileExt( $oiCi ), 16 ) );
}

function _CacheCompDf( $data, $level = -1 )
{

	$ctx = deflate_init( ZLIB_ENCODING_RAW, array( 'level' => $level ) );
	if( $ctx === false )
		return( false );

	$data = deflate_add( $ctx, $data, ZLIB_FULL_FLUSH );
	if( $data === false )
		return( false );

	$blockLast = deflate_add( $ctx, '', ZLIB_FINISH );
	if( $blockLast !== "\x03\0" )
		return( false );

	return( $data );
}

function _CacheCompBr( $data, $level = 11 )
{

	$ctx = Gen::CallFunc( 'brotli_compress_init', array( $level, BROTLI_GENERIC ), false );
	if( !$ctx )
		return( false );

	$blockFirst = brotli_compress_add( $ctx, '', 1 );
	if( $blockFirst !== "\x6b\x00" )
		return( false );

	$data = brotli_compress_add( $ctx, $data, 1 );
	if( $data === false )
		return( false );

	$blockLast = brotli_compress_add( $ctx, '', BROTLI_FINISH );
	if( $blockLast !== "\x03" )
		return( false );

	return( $data );
}

function IsBrotliAvailable()
{
	return( function_exists( 'brotli_compress_init' ) );
}

function CacheCvs( $sz, $szOrig )
{
	return( $sz !== false && ( ( $sz === 0 && $szOrig === 0 ) || ( $sz !== 0 && $szOrig !== 0 ) ) );
}

function IsSrvNotSupportGzAssets()
{

	return( preg_match( '@litespeed@i', ($_SERVER[ 'SERVER_SOFTWARE' ]??'') ) );
}

function CacheCgf( $settCache, $dataPath, $oiCi, $fileExt, $dataFileExt = '' )
{
	return( $dataPath . '/' . CacheCgif( $settCache, $oiCi ) . '.' . $fileExt . $dataFileExt );
}

function UseGzAssets( $settCache )
{
	return( Gen::GetArrField( $settCache, array( 'useDataComprAssets' ), false ) && !IsSrvNotSupportGzAssets() );
}

function CacheCgif( $settCache, $oiCi )
{
	$oiCif = '';

	$nLvlTotal = 0;
	foreach( Gen::GetArrField( $settCache, array( 'dataLvl' ), array() ) as $nLvl )
	{
		$oiCif .= substr( $oiCi, $nLvlTotal, $nLvl ) . '/';
		$nLvlTotal += $nLvl;
	}

	$oiCif .= substr( $oiCi, $nLvlTotal );
	return( $oiCif );
}

function CacheCw( $cbWrite, $settCache, $siteRootDataPath, $dataPath, $composite, $content, $type, $fileExt = null )
{
	if( !$fileExt )
		$fileExt = $type;

	if( $type != 'html' )
		$dataPath .= '/' . $type;

	$oiCi = @md5( $content ) . '.' . sprintf( '%x', strlen( $content ) );
	$oiCfn = CacheCgif( $settCache, $oiCi ) . '.' . $fileExt;

	if( !$cbWrite( $settCache, $dataPath, $composite, $content, $type, $oiCfn ) )
		return( null );

	if( $siteRootDataPath !== null )
		$relFilePath = substr( $dataPath, strlen( $siteRootDataPath ) + 1 ) . '/';
	else
		$relFilePath = '';
	$relFilePath .= $oiCfn;

	return( array( 'id' => $oiCi, 'relFilePath' => $relFilePath ) );
}

function Images_ProcessSrc_ConvertAll_GetAssociatedFiles( $file, $a = array() )
{
	$fileExt = Gen::GetFileExt( $file );
	$aTypeFrom = array( 'jpe','jpg','jpeg','png','gif','bmp' );
	foreach( array( 'webp','avif' ) as $type )
	{
		if( in_array( $fileExt, $aTypeFrom ) )
		{
			$fileCnv = $file . '.' . $type;
			$a[] = $fileCnv;

			$fileCnvStat = $fileCnv . '.json';
			$a[] = $fileCnvStat;
		}

		$aTypeFrom[] = $type;
	}

	return( $a );
}

function CacheCts( $file, $mtime = null )
{
	if( $mtime === null )
		$mtime = time();

	foreach( Images_ProcessSrc_ConvertAll_GetAssociatedFiles( $file, array( $file ) ) as $file )
		Gen::Touch( $file, $mtime );
}

function CacheCwEx( $settCache, $dataPath, $composite, $content, $type, $oiCfn )
{
	$dataComprs = Gen::GetArrField( $settCache, array( 'dataCompr' ), array() );
	if( empty( $dataComprs ) )
		$dataComprs[] = '';

	if( $type != 'html' && !$composite )
	{
		if( ( $type != 'css' && $type != 'js' ) || !UseGzAssets( $settCache ) )
			$dataComprs = array( '' );
		else if( !in_array( '', $dataComprs, true ) )
			$dataComprs[] = '';
	}

	$writeOk = true;

	foreach( $dataComprs as $dataCompr )
	{
		$dataFileExt = _GetDataFileComprExt( $dataCompr, $composite );
		if( $dataFileExt === null )
		{
			$writeOk = false;
			Gen::LastErrDsc_Set( LocId::Pack( 'DataComprUnsupp_%1$s', null, array( $dataCompr ) ) );
			break;
		}

		$oiCf = $dataPath . '/' . $oiCfn . $dataFileExt;

		$lock = new Lock( 'dtl', dirname( $dataPath ) );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );

			$writeOk = false;
			Gen::LastErrDsc_Set( $lock -> GetErrDescr() );
			break;
		}

		if( CacheCvs( Gen::FileSize( $oiCf ), strlen( $content ) ) )
		{
			CacheCts( $oiCf );
			$lock -> Release();
			continue;
		}

		$oiCfTmp = $oiCf . '.tmp';
		Gen::FileOpenWithMakeDir( $chunkFileStm, $oiCfTmp, 'wb' );
		if( $chunkFileStm )
		{
			{
				$contentWrite = false;
				switch( $dataCompr )
				{
				case '':
					$contentWrite = $content;
					break;

				case 'deflate':
					$contentWrite = ( $dataFileExt == '.gz' ) ? @gzencode( $content, 9 ) : _CacheCompDf( $content, 9 );
					break;

				case 'brotli':
					$contentWrite = ( $dataFileExt == '.br' ) ? Gen::CallFunc( 'brotli_compress', array( $content, 11 ), false ) : _CacheCompBr( $content, 11 );
					break;
				}

				if( $contentWrite === false || $contentWrite === null )
				{
					$writeOk = false;
					Gen::LastErrDsc_Set( LocId::Pack( 'DataComprErr_%1$s', null, array( $dataCompr ) ) );
				}
				else if( @fwrite( $chunkFileStm, $contentWrite ) === false )
				{
					$writeOk = false;
					Gen::LastErrDsc_Set( LocId::Pack( 'FileWriteErr_%1$s', 'Common', array( $oiCfTmp ) ) );
				}

				unset( $contentWrite );
			}

			@fclose( $chunkFileStm );

			if( $writeOk && !@rename( $oiCfTmp, $oiCf ) )
			{
				$writeOk = false;
				Gen::LastErrDsc_Set( LocId::Pack( 'FileRenameErr_%1$s%2$s', 'Common', array( $oiCfTmp, $oiCf ) ) );
			}
		}
		else
		{
			$writeOk = false;
			Gen::LastErrDsc_Set( LocId::Pack( 'FileWriteErr_%1$s', 'Common', array( $oiCfTmp ) ) );
		}

		if( !$writeOk )
		{
			@unlink( $oiCfTmp );
			@unlink( $oiCf );
			$lock -> Release();
			break;
		}
		else
			CacheCts( $oiCf );

		$lock -> Release();
	}

	return( $writeOk );
}

function CacheCc( $cbCheck, $settCache, $siteRootDataPath, $dataPath, $oiCi, $type, $fileExt = null )
{
	if( !$fileExt )
		$fileExt = $type;

	$oiCif = CacheCgif( $settCache, $oiCi );

	if( $type != 'html' )
		$dataPath .= '/' . $type;

	if( !$cbCheck( $dataPath, $type, $oiCif . '.' . $fileExt ) )
		return( null );

	if( $siteRootDataPath !== null )
		$relFilePath = substr( $dataPath, strlen( $siteRootDataPath ) + 1 ) . '/';
	else
		$relFilePath = '';
	$relFilePath .= $oiCif . '.' . $fileExt;

	return( array( 'id' => $oiCi, 'relFilePath' => $relFilePath ) );
}

function CacheCcEx( $dataPath, $type, $oiCfn )
{
	$oiCf = $dataPath . '/' . $oiCfn;

	$lock = new Lock( 'dtl', dirname( $dataPath ) );
	if( !$lock -> Acquire( 5 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		Gen::LastErrDsc_Set( $lock -> GetErrDescr() );
		return( null );
	}

	if( $readOk = @file_exists( $oiCf ) )
		CacheCts( $oiCf );

	$lock -> Release();

	return( $readOk );
}

function _ContentCw( &$dsc, $data, $type, $settCache, $dataPath )
{
	if( !$data )
		return( true );

	$oiC = CacheCw( '\\seraph_accel\\CacheCwEx', $settCache, null, $dataPath, true, $data, $type );
	if( !$oiC )
		return( false );

	$dsc[ 'p' ][] = $oiC[ 'id' ];
	return( $oiC[ 'id' ] );
}

function ReadSceGf( &$dataPath, $settCache, $oiCi, $type, $fileExt = null )
{
	if( !$fileExt )
		$fileExt = $type;

	if( $type != 'html' )
		$dataPath .= '/' . $type;

	return( CacheCgif( $settCache, $oiCi ) . '.' . $fileExt );
}

function ReadSce( $cbRead, $dataPath, $settCache, $oiCi, $type, $fileExt = null )
{
	$oiCfn = ReadSceGf( $dataPath, $settCache, $oiCi, $type, $fileExt );
	return( $cbRead( $dataPath, $settCache, $type, $oiCi, $oiCfn ) );
}

function CacheCrEx( $dataPath, $settCache, $type, $oiCi, $oiCfn )
{
	$dataComprs = Gen::GetArrField( $settCache, array( 'dataCompr' ), array() );
	if( empty( $dataComprs ) )
		$dataComprs[] = '';

	if( $type != 'html' )
	{
		if( $type != 'css' && $type != 'js' )
			$dataComprs = array( '' );
		else if( !in_array( '', $dataComprs, true ) )
			$dataComprs[] = '';
	}

	$oiCf = _GetCcf2( $oiCfn, '', $dataPath, time(), $dataComprs );
	if( !$oiCf )
		return( null );

	$oiCd = _GetCfc( $oiCf );
	if( $oiCd === false || !CacheCvs( strlen( $oiCd ), GetCacheCos( $oiCi ) ) )
		return( null );

	switch( $oiCf[ 'fmt' ] )
	{
	case '.gz':				$oiCd = @gzdecode( $oiCd ); break;
	case '.deflu':		$oiCd = @gzinflate( $oiCd . "\x03\0" ); break;
	case '.br':				$oiCd = Gen::CallFunc( 'brotli_uncompress', array( $oiCd ), false ); break;
	case '.brua':		$oiCd = Gen::CallFunc( 'brotli_uncompress', array( "\x6b\x00" . $oiCd . "\x03" ), false ); break;
	}

	if( $oiCd === false )
		return( null );

	return( $oiCd );
}

function CacheReadDsc( $filePath )
{
	if( !@file_exists( $filePath ) )
		return( false );
	return( Gen::UnserializeEx( @file_get_contents( $filePath ) ) );
}

function CacheDscUpdate( $lock, $settCache, $content, $deps, $subParts, $dataPath, $tmp = false, $tmpCont = null, $origContHash = null, $learnId = null )
{
	global $seraph_accel_g_dscFile;
	global $seraph_accel_g_dscFilePending;
	global $seraph_accel_g_simpCacheMode;

	$contentType = 'html';
	if( is_string( $seraph_accel_g_simpCacheMode ) && Gen::StrStartsWith( ( string )$seraph_accel_g_simpCacheMode, 'data:' ) )
		$contentType = substr( $seraph_accel_g_simpCacheMode, 5 );

	$dsc = array( 'p' => array() );

	$writeOk = true;

		$writeOk = !!_ContentCw( $dsc, $content, $contentType, $settCache, $dataPath );

	$dsc[ 'c' ] = pack( 'V', crc32( $content ) );
	$dsc[ 'a' ] = hash( 'adler32', $content, true );

	if( $deps )
		$dsc[ 's' ] = $deps;

	if( !$lock -> Acquire( 2 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 2 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return( null );
	}

	if( $writeOk )
	{
		$dscOld = CacheReadDsc( $seraph_accel_g_dscFile );

		if( $tmp && $dscOld && isset( $dscOld[ 'b' ] ) )
			$dsc[ 'b' ] = $dscOld[ 'b' ];

		{
			if( !$tmp && $dscOld && isset( $dscOld[ 't' ] ) )
				$hdrs = ($dscOld[ 'hd' ]??null);
			else
				$hdrs = GetCurHdrsToStoreInCache( $settCache );

			if( $hdrs )
				$dsc[ 'hd' ] = $hdrs;
		}

		$dscFileNew = $seraph_accel_g_dscFile . '.new';

		if( @file_put_contents( $dscFileNew, Gen::Serialize( $dsc ) ) === false )
		{
			Gen::LastErrDsc_Set( LocId::Pack( 'FileWriteErr_%1$s', 'Common', array( $dscFileNew ) ) );
			$writeOk = false;
		}

		if( $writeOk )
		{
			$preservedFileTime = Gen::FileMTime( $seraph_accel_g_dscFile );
			if( $preservedFileTime === false )
			{
				if( $tmp )
					$preservedFileTime = 5;
			}
			else if( $preservedFileTime > 0 && !$tmp )
				$preservedFileTime = false;

			if( $preservedFileTime !== false && !@touch( $dscFileNew, $preservedFileTime ) )
			{
				Gen::LastErrDsc_Set( LocId::Pack( 'FileModifyErr_%1$s', 'Common', array( $dscFileNew ) ) );
				$writeOk = false;
			}

			if( $writeOk && !@rename( $dscFileNew, $seraph_accel_g_dscFile ) )
			{
				Gen::LastErrDsc_Set( LocId::Pack( 'FileRenameErr_%1$s%2$s', 'Common', array( $dscFileNew, $seraph_accel_g_dscFile ) ) );
				$writeOk = false;
			}
			else if( !$tmp && $dscOld && isset( $dscOld[ 't' ] ) )
			{
				if( is_string( $dscOld[ 't' ] ) )
					$oiCi = $dscOld[ 't' ];
				else
					$oiCi = Gen::GetArrField( $dscOld, array( 'p', 0 ) );

				if( $oiCi )
					foreach( glob( $dataPath . '/' . CacheCgif( $settCache, $oiCi ) . '.html*', GLOB_NOSORT ) as $file )
						@unlink( $file );
			}
		}

		if( !$writeOk )
		{

			@unlink( $dscFileNew );
		}
	}

	if( $tmp !== 'u' )
		$ulr = @unlink( $seraph_accel_g_dscFilePending );
	if( !$tmp && Gen::StrEndsWith( $seraph_accel_g_dscFilePending, '.pp' ) )
		@unlink( substr( $seraph_accel_g_dscFilePending, 0, -1 ) );

	$lock -> Release();

	return( $writeOk ? $dsc : null );
}

function CacheDoesCronDelayPageLoad()
{
	if( !Wp::IsCronEnabled() )
		return( false );
	if( Gen::IsRequestSessionsCanBeClosedForContinueBgWork() )
		return( false );
	return( true );
}

function CacheFem()
{

	@error_reporting( E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR );
	@ini_set( 'display_errors', 'Off' );

	set_error_handler(
		function( $errno, $errstr, $errfile, $errline, $errcontext = null )
		{
			if( $errno & ( E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR ) )
				return( false );
			return( true );
		}
	);
}

function CacheDoCronAndEndRequest()
{
	global $seraph_accel_g_prepPrms;

	if( $seraph_accel_g_prepPrms !== null || !Wp::IsCronEnabled() || !Gen::GetArrField( Plugin::SettGet(), array( 'cache', 'cron' ), false ) )
		return( null );

	if( !Gen::CloseCurRequestSessionForContinueBgWork() )
		return( false );

	CacheFem();

	add_action( 'wp_loaded', function() { if( Wp::GetFilters( 'init', 'wp_cron' ) ) wp_cron(); exit(); }, -999999 );
	return( true );
}

function GetContentProcessorForce( $sett )
{

	if( !($sett[ 'debug' ]??null) )
		return( null );

	if( isset( $_REQUEST[ 'seraph_accel_proc' ] ) )
		return( Gen::SanitizeTextData( $_REQUEST[ 'seraph_accel_proc' ] ) );

	if( isset( $_COOKIE[ 'seraph_accel_proc' ] ) )
		return( Gen::SanitizeTextData( $_COOKIE[ 'seraph_accel_proc' ] ) );

	return( null );
}

function ApplyContentProcessorForceSett( &$sett, $settContPrOverride )
{
	if( !$settContPrOverride )
		return;

	if( $settContPrOverride === '1' )
		return;

	$settContPrOverride = @json_decode( @base64_decode( $settContPrOverride ), true );
	if( is_array( $settContPrOverride ) )
	{
		$settContPrOverride[ 'enable' ] = true;
		$sett[ 'contPr' ] = $settContPrOverride;
	}
}

function GetCacheSessionSrvState( $dirSesss )
{
	$ctx = array( 'tmLast' => 0, 'stateId' => '' );

	Gen::DirEnum( $dirSesss . '/st_s', $ctx,
		function( $path, $file, &$ctx )
		{
			if( @filemtime( $path . '/' . $file ) > $ctx[ 'tmLast' ] )
				$ctx[ 'stateId' ] = $file;
		}
	);

	return( $ctx[ 'stateId' ] );
}

function SetCacheSessionSrvState( $dirSesss, $stateId )
{
	$dirSesss = $dirSesss . '/st_s';

	$hr = Gen::MakeDir( $dirSesss );
	if( Gen::HrFail( $hr ) )
		return( $hr );

	@touch( $dirSesss . '/' . $stateId );

	$ctx = array( 'stateId' => $stateId );

	if( !Gen::DirEnum( $dirSesss, $ctx,
		function( $path, $file, &$ctx )
		{
			if( $file != $ctx[ 'stateId' ] )
				@unlink( $path . '/' . $file );
		}
	) )
	{
		return( Gen::E_FAIL );
	}

	return( Gen::S_OK );
}

const TOF_COMPR_MAX	= 9;

function Tof_GetFileData( $dir, $id, $ver = null, $compressed = false, $oiCi = null )
{
	return( Tof_GetFileDataCb( '\\seraph_accel\\Tof_GetFileDataEx', $dir, $id, $ver, $compressed, $oiCi ) );
}

function Tof_GetFileDataCb( $cbGet, $dir, $id, $ver = null, $compressed = false, $oiCi = null )
{
	if( $oiCi !== null )
		$id = $oiCi . '.' . $id;

	$data = $cbGet( $dir, $id );
	if( $compressed )
		$data = @gzdecode( $data );
	$data = Gen::UnserializeEx( $data );

	if( !is_array( $data ) )
		$data = array();

	if( $ver )
	{
		$vFrom = ($data[ 'v' ]??null);
		if( is_array( $ver ) )
		{
			if( $ver[ 0 ] !== $vFrom )
				$data = call_user_func( $ver[ 1 ], $data, $vFrom );
		}
		else if( $ver !== $vFrom )
			$data = array();
	}

	return( $data );
}

function Tof_GetFileDataEx( $dir, $id )
{
	return( @file_get_contents( $dir . '/' . $id ) );
}

function Tof_SetFileData( $dir, $id, $data, $ver = null, $compressed = false, &$oiCi = null )
{
	return( Tof_SetFileDataCb( '\\seraph_accel\\Tof_SetFileDataEx', $dir, $id, $data, $ver, $compressed, $oiCi ) );
}

function Tof_SetFileDataCb( $cbSet, $dir, $id, $data, $ver = null, $compressed = false, &$oiCi = null )
{
	if( $ver )
		$data[ 'v' ] = $ver;

	$data = Gen::Serialize( $data );
	$overwrite = true;

	if( $oiCi !== null )
	{
		$oiCi = @md5( $data ) . '.' . sprintf( '%x', strlen( $data ) );
		$id = $oiCi . '.' . $id;

		$overwrite = false;
	}

	if( $compressed !== false )
		$data = @gzencode( $data, is_int( $compressed ) ? $compressed : -1 );

	return( $cbSet( $dir, $id, $data, $overwrite ) );
}

function Tof_SetFileDataEx( $dir, $id, $data, $overwrite = true )
{
	$r = Gen::FileWriteTmpAndReplace( null, $dir . '/' . $id, $data, null, false, $overwrite, true );
	return( $r === null ? Gen::S_FALSE : ( $r ? Gen::S_OK : Gen::E_FAIL ) );
}

function GetCacheSiteIdAdjustPath( $sites, &$addr, &$siteSubId, &$path, $bPathLwr = true )
{
	if( !is_array( $sites ) )
		return( null );

	if( $path )
		$addr .= '/' . $path;

	$addrSite = $addr;
	for( ;; )
	{
		$id = ($sites[ $bPathLwr ? $addrSite : strtolower( $addrSite ) ]??null);
		if( $id )
		{
			$path = ltrim( substr( $addr, strlen( $addrSite ) ), '/' );

			$posSubSite = strpos( $id, '-' );
			if( $posSubSite !== false )
			{
				$siteSubId = substr( $id, $posSubSite + 1 );
				$id = substr( $id, 0, $posSubSite );
			}

			$addr = $addrSite;
			return( $id );
		}
		else if( $id === false )
			break;

		$addrSiteNext = dirname( $addrSite );
		if( $addrSiteNext === $addrSite )
			break;
		$addrSite = $addrSiteNext;
		unset( $addrSiteNext );
	}

	return( null );
}

function GetSiteIds()
{
	static $aIds;

	if( $aIds !== null )
		return( $aIds );

	global $seraph_accel_sites;

	$aIds = array();
	foreach( ( array )$seraph_accel_sites as $id )
	{
		$posSubSite = strpos( $id, '-' );
		if( $posSubSite !== false )
			$id = substr( $id, 0, $posSubSite );
		$aIds[ $id ] = true;
	}

	return( $aIds = array_keys( $aIds ) );
}

function CachePathNormalize( $path, &$pathIsDir, $bLwr = true )
{
	if( $path == '/' )
	{
		$pathIsDir = true;
		$path = '';
	}
	else
	{
		$path = ltrim( $path, '/' );
		if( $bLwr )
			$path = strtolower( $path );

		if( substr( $path, -1 ) == '/' )
		{
			$pathIsDir = true;
			$path = rtrim( $path, '/' );
		}
	}

	return( Gen::GetNormalizedPath( $path ) );
}

function ParseContCachePathArgs( $serverArgs, &$args )
{

	$path = ($serverArgs[ 'REQUEST_URI' ]??null);
	$posQuery = strpos( $path, '?' );

	if( $posQuery !== false )
	{
		$queryOrig = substr( $path, $posQuery + 1 );
		if( $args === null || $queryOrig != ($serverArgs[ 'QUERY_STRING' ]??null) )
		{
			$args = array();
			@parse_str( $queryOrig, $args );
		}

		$path = substr( $path, 0, $posQuery );
	}
	else
		$args = array();

	return( $path );
}

function GetContCacheEarlySkipData( &$pathOrig = null , &$path = null , &$pathIsDir = null , &$args = null  )
{
	global $seraph_accel_g_cacheSkipData;

	if( $seraph_accel_g_cacheSkipData !== null )
		return( $seraph_accel_g_cacheSkipData );

	$seraph_accel_g_cacheSkipData = false;

	if( defined( 'SID' ) && SID != '' )
		$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'sid' ) );
	else if( defined( 'DOING_CRON' ) || isset( $_REQUEST[ 'doing_wp_cron' ] ) )
		$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'cron' ) );
	else if( isset( $_REQUEST[ 'seraph_accel_at' ] ) )
		$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'seraph_accel_at:' . Gen::SanitizeId( $_REQUEST[ 'seraph_accel_at' ] ) ) );
	else
	{
		$pathOrig = ParseContCachePathArgs( $_SERVER, $args );
		$path = CachePathNormalize( $pathOrig, $pathIsDir );

		if( is_admin() )
			$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'admin' ) );
		else if( defined( 'XMLRPC_REQUEST' ) )
			$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'xmlrpc' ) );
		else if( strpos( $path, 'robots.txt' ) !== false )
			$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'robots' ) );
		else if( strpos( $path, '.htaccess' ) !== false )
			$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'htaccess' ) );
		else if( isset( $_SERVER[ 'HTTP_LINGUISE_ORIGINAL_LANGUAGE' ] ) )
			$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'linguiseGetOrig' ) );
		else if( ( $pos = strpos( '/' . $path, '/wp-' ) ) !== false )
		{
			if( !Gen::StrStartsWith( substr( $path, $pos ), basename( WP_CONTENT_DIR ) ) )
				$seraph_accel_g_cacheSkipData = array( 'skipped', array( 'reason' => 'wpUrl' ) );
		}
	}

	return( $seraph_accel_g_cacheSkipData );
}

function CacheOpUrl_GetFullUrl( $url )
{
	if( ($url[ 0 ]??null) === '/' && ($url[ 1 ]??null) === '/' )
	{
	}
	else if( strpos( $url, '://' ) === false )
	{
		if( $url && $url[ 0 ] != '/' )
			$url = '/' . $url;
		$url = rtrim( Wp::GetSiteRootUrl(), '/' ) . $url;
	}

	return( $url );
}

function CacheOpUrl_ParseUrl( $url, &$siteAddr = null, &$siteSubId = null, &$path = null, &$query = null )
{
	global $seraph_accel_sites;

	$url = CacheOpUrl_GetFullUrl( $url );

	$urlComps = Net::UrlParse( $url, Net::URLPARSE_F_PATH_FIXFIRSTSLASH | Net::URLPARSE_F_PRESERVEEMPTIES );
	if( !($urlComps[ 'scheme' ]??null) )
		Net::GetUrlWithoutProtoEx( Wp::GetSiteRootUrl(), $urlComps[ 'scheme' ] );

	$host = Net::GetSiteAddrFromUrl( Net::UrlDeParse( $urlComps, 0, array(), array( PHP_URL_SCHEME, PHP_URL_HOST, PHP_URL_PORT ) ) );
	$path = CachePathNormalize( $urlComps[ 'path' ], $pathIsDir, false );
	$query = ($urlComps[ 'query' ]??null);
	$siteId = GetCacheSiteIdAdjustPath( $seraph_accel_sites, $host, $siteSubId, $path, false );
	$siteAddr = $urlComps[ 'scheme' ] . '://' . $host;

	if( $pathIsDir )
		$path .= '/';
	if( $path && $path[ 0 ] != '/' )
		$path = '/' . $path;

	return( $siteId );
}

function _NormalizeExclPath( &$path )
{
	if( strlen( $path ) > 1 && $path[ 0 ] === '/' )
		$path = substr( $path, 1 );
}

function IsUriByPartsExcluded( $settCache, $path, &$query )
{
	$bDeParseArgs = false;
	if( is_string( $query ) )
	{
		$query = Net::UrlParseQuery( $query );
		$bDeParseArgs = true;
	}

	_NormalizeExclPath( $path );
	$skipStatus = _ContProcGetExclStatus( $settCache, Gen::GetArrField( $settCache, array( 'ctxGrps' ), array() ), null, null, $path, $path, $query, true );

	if( $bDeParseArgs )
	{
		$query = Net::UrlBuildQuery( $query );
		if( !$query )
			$query = null;
	}

	return( $skipStatus );
}

function CheckPathInUriList( $a, $path, $pathOrig = null )
{
	if( !is_string( $path ) )
		$path = '';
	if( $pathOrig === null )
		$pathOrig = $path;

	foreach( $a as $aa )
	{
		_NormalizeExclPath( $aa );

		$matched = false;
		foreach( ExprConditionsSet_Parse( $aa ) as $e )
		{
			if( IsStrRegExp( $e[ 'expr' ] ) )
			{
				if( @preg_match( $e[ 'expr' ], $pathOrig, $valFound ) )
					$valFound = count( $valFound ) > 1 ? $valFound[ 1 ] : $valFound[ 0 ];
				else
					$valFound = '';
			}
			else if( Gen::StrIStartsWith( $path, $e[ 'expr' ] ) )
				$valFound = $path;
			else
				$valFound = '';

			$matched = ExprConditionsSet_ItemOp( $e, $valFound );
			if( !$matched )
				break;
		}

		if( $matched )
			return( $aa );
	}

	return( null );
}

function _ContProcGetExclStatus( $settCache, $ctxGrps, $userAgent, $cookies, $path, $pathOrig, &$args, $adjustArgs = false, &$aArgRemove = array() )
{

	if( !empty( $args ) )
	{
		if( $adjustArgs )
			$aArgProcess = &$args;
		else
		{
			$argsTmp = $args;
			$aArgProcess = &$argsTmp;
		}

		if( Gen::GetArrField( $settCache, array( 'skipArgsEnable' ), false ) && Gen::GetArrField( $settCache, array( 'skipArgsAll' ), false ) )
		{
			if( !Gen::GetArrField( $settCache, array( 'exclArgsAll' ), true ) )
			{
				$exclArgs = Gen::GetArrField( $settCache, array( 'exclArgs' ), array() );
				foreach( $aArgProcess as $argKey => $argVal )
				{
					foreach( $exclArgs as $a )
						if( ContProcGetExclStatus_KeyValMatch( $a, $argKey, $argVal ) )
							return( 'exclArgs:' . $a );

					foreach( $ctxGrps as $ctxGrp )
					{
						if( !($ctxGrp[ 'enable' ]??null) )
							continue;

						$ctxArgs = Gen::GetArrField( $ctxGrp, array( 'args' ), array() );
						foreach( $ctxArgs as $a )
							if( Gen::StrIStartsWith( $argKey, $a ) )
								return( 'exclUserCtxArgs:' . $a );
					}
				}
			}

			$aArgRemove = array_keys( $aArgProcess );
			$aArgProcess = array();
		}
		else
		{
			if( Gen::GetArrField( $settCache, array( 'exclArgsAll' ), true ) )
			{
				if( Gen::GetArrField( $settCache, array( 'skipArgsEnable' ), true ) )
				{
					$skipArgs = Gen::GetArrField( $settCache, array( 'skipArgs' ), array() );

					foreach( $aArgProcess as $argKey => $argVal )
					{
						foreach( $skipArgs as $a )
							if( ContProcGetExclStatus_KeyValMatch( $a, $argKey, $argVal ) )
								unset( $aArgProcess[ $argKey ] );
					}
				}

				if( !empty( $aArgProcess ) )
					return( 'exclArgsAll' );
			}
			else
			{
				$exclArgs = Gen::GetArrField( $settCache, array( 'exclArgs' ), array() );
				$skipArgs = Gen::GetArrField( $settCache, array( 'skipArgsEnable' ), false ) ? Gen::GetArrField( $settCache, array( 'skipArgs' ), array() ) : array();
				foreach( $aArgProcess as $argKey => $argVal )
				{
					foreach( $exclArgs as $a )
						if( ContProcGetExclStatus_KeyValMatch( $a, $argKey, $argVal ) )
							return( 'exclArgs:' . $a );

					foreach( $ctxGrps as $ctxGrp )
					{
						if( !($ctxGrp[ 'enable' ]??null) )
							continue;

						$ctxArgs = Gen::GetArrField( $ctxGrp, array( 'args' ), array() );
						foreach( $ctxArgs as $a )
							if( Gen::StrIStartsWith( $argKey, $a ) )
								return( 'exclUserCtxArgs:' . $a );
					}

					foreach( $skipArgs as $a )
						if( ContProcGetExclStatus_KeyValMatch( $a, $argKey, $argVal ) )
						{
							$aArgRemove[] = $argKey;
							unset( $aArgProcess[ $argKey ] );
						}
				}
			}
		}

		unset( $aArgProcess );
	}

	if( $uriExcl = CheckPathInUriList( Gen::GetArrField( $settCache, array( 'urisExcl' ), array() ), $path, $pathOrig ) )
		return( 'exclUris:' . $uriExcl );

	if( $userAgent )
		foreach( Gen::GetArrField( $settCache, array( 'exclAgents' ), array() ) as $e )
			if( stripos( $userAgent, $e ) !== false )
				return( 'exclAgents:' . $e );

	$exclCookies = Gen::GetArrField( $settCache, array( 'exclCookies' ), array() );
	if( $exclCookies && $cookies )
		foreach( $cookies as $cookKey => $cookVal )
			foreach( $exclCookies as $e )
				if( Gen::StrIStartsWith( $cookKey, $e ) )
					return( 'exclCookies:' . $e );

	return( false );
}

function ContProcGetExclStatus_KeyValMatch( $expr, $k, $v, $sep = '=' )
{
	$found = false;
	foreach( ExprConditionsSet_Parse( $expr ) as $e )
	{
		$val = false;
		if( IsStrRegExp( $e[ 'expr' ] ) )
		{
			if( @preg_match( $e[ 'expr' ] . 'S', $k . $sep . $v, $m ) )
				$val = count( $m ) > 1 ? $m[ 1 ] : $m[ 0 ];
		}
		else if( Gen::StrIStartsWith( $k, $e[ 'expr' ] ) )
			$val = true;

		if( !ExprConditionsSet_ItemOp( $e, $val ) )
			return( false );

		$found = true;
	}

	return( $found );
}

function ContProcGetExclStatus( $siteId, $settCache, $path, $pathOrig, $pathIsDir, &$args, &$varsOut, $adjustArgs = true, $adjustStat = true )
{
	global $seraph_accel_g_contProcGetExclStatus;
	global $seraph_accel_g_prepContIsUserCtx;
	global $seraph_accel_g_cacheCtxSkip;

	if( $seraph_accel_g_contProcGetExclStatus !== null )
		return( $seraph_accel_g_contProcGetExclStatus );

	$tmCur = Gen::GetCurRequestTime();

	$varsOut = array();

	$userAgent = strtolower( ($_SERVER[ 'HTTP_USER_AGENT' ]??'') );

	$varsOut[ 'tmCur' ] = $tmCur;
	$varsOut[ 'userAgent' ] = $userAgent;
	$varsOut[ 'aArgRemove' ] = array();

	$ctxGrps = Gen::GetArrField( $settCache, array( 'ctxGrps' ), array() );

	if( $pathIsDir )
		$path .= '/';
	$seraph_accel_g_contProcGetExclStatus = _ContProcGetExclStatus( $settCache, $ctxGrps, $userAgent, $_COOKIE, $path, $pathOrig, $args, $adjustArgs, $varsOut[ 'aArgRemove' ] );
	if( $seraph_accel_g_contProcGetExclStatus )
	{

		return( $seraph_accel_g_contProcGetExclStatus );
	}

	$sessInfo = GetCacheCurUserSession( $siteId, $seraph_accel_g_cacheCtxSkip );

	$userId = ($sessInfo[ 'userId' ]??null);

	$varsOut[ 'sessInfo' ] = $sessInfo;
	$varsOut[ 'userId' ] = $userId;

	if( !$seraph_accel_g_cacheCtxSkip )
	{
		$stateCookId = GetCookiesState( $ctxGrps, $_COOKIE );

		if( $stateCookId || $userId )
		{

			$seraph_accel_g_prepContIsUserCtx = true;

				$seraph_accel_g_contProcGetExclStatus = 'userCtx';
		}

		$shouldCurUserSessionExist = ShouldCurUserSessionExist();
	}
	else
	{
		$stateCookId = '';

		$shouldCurUserSessionExist = false;
	}

	$varsOut[ 'stateCookId' ] = $stateCookId;

	if( ( !($sessInfo[ 'sessId' ]??null) && ( $shouldCurUserSessionExist || $stateCookId ) ) || ( $shouldCurUserSessionExist && !$userId ) )
	{

		$seraph_accel_g_contProcGetExclStatus = Gen::GetArrField( $settCache, array( 'ctx' ), false ) ? 'noCacheSession' : 'userCtx';
	}

	return( $seraph_accel_g_contProcGetExclStatus );
}

function IsStrRegExp( $s )
{
	static $g_sDelims = '/~@;%`#';

	$pos = strpos( $g_sDelims, ($s[ 0 ]??null) );
	if( $pos === false )
		return( false );
	return( $g_sDelims[ $pos ] );
}

function IsStrRegExpWithSimpStrSrch( $s, $delim = null )
{
	if( $delim === null )
		$delim = IsStrRegExp( $s );
	if( !$delim )
		return( false );

	$expr = '@^\\' . $delim . '(?:\\^|\\\\W)([\\w\\-]+)(?:\\$|\\\\W)\\' . $delim . '[iuS]*$@';
	if( !preg_match( $expr, $s, $m ) )
		return( false );
	return( $m[ 1 ] );
}

function ExprConditionsSet_Parse( $expr, $bStudy = false )
{
	static $g_aStudy;

	if( $bStudy )
	{
		$a = ($g_aStudy[ $expr ]??null);
		if( $a )
			return( $a );
	}

	$a = explode( ' & ', $expr );
	foreach( $a as &$e )
	{
		$e = trim( $e );

		if( ( $posVal = strpos( $e, ' != ' ) ) !== false )
			$e = array( 'expr' => trim( substr( $e, 0, $posVal ) ), 'op' => 'ne', 'v' => trim( substr( $e, $posVal + 4 ) ) );
		else if( ( $posVal = strpos( $e, ' = ' ) ) !== false )
			$e = array( 'expr' => trim( substr( $e, 0, $posVal ) ), 'op' => 'e', 'v' => trim( substr( $e, $posVal + 3 ) ) );
		else if( ( $posVal = strpos( $e, ' < ' ) ) !== false )
			$e = array( 'expr' => trim( substr( $e, 0, $posVal ) ), 'op' => '<', 'v' => _ExprConditionsSet_Parse_Val( trim( substr( $e, $posVal + 3 ) ) ) );
		else if( ( $posVal = strpos( $e, ' > ' ) ) !== false )
			$e = array( 'expr' => trim( substr( $e, 0, $posVal ) ), 'op' => '>', 'v' => _ExprConditionsSet_Parse_Val( trim( substr( $e, $posVal + 3 ) ) ) );
		else if( ( $posVal = strpos( $e, ' >= ' ) ) !== false )
			$e = array( 'expr' => trim( substr( $e, 0, $posVal ) ), 'op' => '>=', 'v' => _ExprConditionsSet_Parse_Val( trim( substr( $e, $posVal + 4 ) ) ) );
		else if( ( $posVal = strpos( $e, ' <= ' ) ) !== false )
			$e = array( 'expr' => trim( substr( $e, 0, $posVal ) ), 'op' => '<=', 'v' => _ExprConditionsSet_Parse_Val( trim( substr( $e, $posVal + 4 ) ) ) );
		else if( Gen::StrStartsWith( $e, '!' ) )
			$e = array( 'expr' => trim( substr( $e, 1 ) ), 'op' => 'v' );
		else
			$e = array( 'expr' => $e, 'op' => '' );
	}

	if( $bStudy )
		$g_aStudy[ $expr ] = $a;

	return( $a );
}

function _ExprConditionsSet_Parse_Val( $ev )
{
	if( !preg_match( '@^\\d+(?:\\.\\d+)?(KB|MB)$@', $ev, $m ) )
		return( $ev );

	$ev = ( float )substr( $ev, 0, strlen( $ev ) - strlen( $m[ 1 ] ) );
	if( $m[ 1 ] == 'KB' )
		$ev *= 1024;
	else if( $m[ 1 ] == 'MB' )
		$ev *= 1024 * 1024;

	return( $ev );
}

function ExprConditionsSet_ItemOp( $e, $v )
{
	if( is_array( $v ) )
	{
		$aMatchedKeys = array();

		foreach( $v as $k => $vE )
			if( ExprConditionsSet_ItemOp( $e, $vE ) )
				$aMatchedKeys[] = $k;

		return( $aMatchedKeys );
	}

	switch( $e[ 'op' ] )
	{
	case 'ne':		return( $v !== $e[ 'v' ] );
	case 'e':		return( $v === $e[ 'v' ] );
	case 'v':		return( is_string( $v ) ? !strlen( $v ) : !$v );

	case '<':
	case '>':
	case '>=':
	case '<=':
		if( !is_string( $v ) )
			return( Gen::VarCmp( $v, $e[ 'v' ], $e[ 'op' ] ) );
		return( strlen( $v ) ? @version_compare( $v, ( string )$e[ 'v' ], $e[ 'op' ] ) : false );
	}

	return( is_string( $v ) ? !!strlen( $v ) : !!$v );
}

function ExprConditionsSet_IsItemOpFullSearch( $e )
{
	switch( $e[ 'op' ] )
	{
	case 'ne':
	case 'e':		return( true );

	case '<':
	case '>':
	case '>=':
	case '<=':		return( true );
	}

	return( false );
}

function ExprConditionsSet_IsTrivial( $ee )
{
	return( count( $ee ) == 1 && $ee[ 0 ][ 'op' ] === '' );
}

function ExprConditionsSet_IsRegExp( $ee )
{
	foreach( $ee as $e )
		if( IsStrRegExp( $e[ 'expr' ] ) )
			return( true );
	return( false );
}

function ExprConditionsSet_MatchEx( $aExpr, $cbMatch )
{
	$found = false;
	foreach( $aExpr as $e )
	{
		$val = call_user_func( $cbMatch, $e[ 'expr' ] );
		$matched = ExprConditionsSet_ItemOp( $e, $val );
		if( !$matched )
			return( false );

		$found = $matched;
	}

	return( $found );
}

function ExprConditionsSet_Match( $expr, $cbMatch, $bStudy = false )
{
	return( ExprConditionsSet_MatchEx( ExprConditionsSet_Parse( $expr, $bStudy ), $cbMatch ) );
}

function AccomulateCookiesState( &$state, $cookies, $elems, &$aCookieMatched = null )
{
	foreach( $elems as $ee )
	{
		$statePart = '';
		foreach( ExprConditionsSet_Parse( $ee ) as $e )
		{
			$isRegExp = IsStrRegExp( $e[ 'expr' ] );

			$cookieVals = array();
			foreach( $cookies as $cookKey => $cookVal )
			{
				if( $isRegExp ? @preg_match( $e[ 'expr' ], $cookKey ) : Gen::StrIStartsWith( $cookKey, $e[ 'expr' ] ) )
				{
					$cookieVals[] = $cookVal;
					if( $aCookieMatched !== null )
						$aCookieMatched[ $cookKey ] = $cookVal;
				}
			}
			if( !$cookieVals )
				$cookieVals = array( '' );

			$found = false;
			foreach( $cookieVals as $cookVal )
			{
				if( ExprConditionsSet_ItemOp( $e, $cookVal ) )
				{
					$statePart .= strlen( $cookVal ) ? $cookVal : '!';
					$found = true;
				}
			}

			if( !$found )
			{
				$statePart = '';
				break;
			}
		}

		$state .= $statePart;
	}
}

function AccomulateHdrsState( &$state, &$aCurHdr, $elems )
{
	foreach( $elems as $ee )
	{
		$statePart = '';
		foreach( ExprConditionsSet_Parse( $ee ) as $e )
		{
			if( $aCurHdr === null )
				$aCurHdr = Net::GetRequestHeaders( null, false, true );

			$isRegExp = IsStrRegExp( $e[ 'expr' ] );

			$vals = array();
			foreach( $aCurHdr as $hdr )
			{
				if( $isRegExp )
				{
					if( @preg_match( $e[ 'expr' ], $hdr, $m ) )
						$vals[] = count( $m ) > 1 ? $m[ 1 ] : $m[ 0 ];
				}
				else if( Gen::StrStartsWith( $hdr, $e[ 'expr' ] ) )
					$vals[] = $hdr;
			}
			if( !$vals )
				$vals = array( '' );

			$found = false;
			foreach( $vals as $val )
			{
				if( ExprConditionsSet_ItemOp( $e, $val ) )
				{
					$statePart .= strlen( $val ) ? $val : '!';
					$found = true;
				}
			}

			if( !$found )
			{
				$statePart = '';
				break;
			}
		}

		$state .= $statePart;
	}
}

function GetCookiesState( $ctxGrps, $cookies )
{
	$stateCookId = '';

	foreach( $ctxGrps as $ctxGrp )
		if( ($ctxGrp[ 'enable' ]??null) )
			AccomulateCookiesState( $stateCookId, $cookies, Gen::GetArrField( $ctxGrp, array( 'cookies' ), array() ) );

	return( $stateCookId );
}

function ContProcGetSkipStatus( $content )
{
	global $seraph_accel_g_contProcGetSkipStatus;
	global $seraph_accel_g_sRedirLocation;
	global $seraph_accel_g_simpCacheMode;

	if( $seraph_accel_g_contProcGetSkipStatus !== null )
		return( $seraph_accel_g_contProcGetSkipStatus );

	if( $seraph_accel_g_simpCacheMode === null && defined( 'REST_REQUEST' ) && REST_REQUEST )
		return( $seraph_accel_g_contProcGetSkipStatus = 'restapi' );

	if( $seraph_accel_g_simpCacheMode === null && defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST )
		return( $seraph_accel_g_contProcGetSkipStatus = 'xmlrpc' );

	$errLast = error_get_last();
	if( Gen::GetArrField( $errLast, array( 'type' ), 0 ) & ( E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR ) )
	{
		$msg = $errLast[ 'message' ];
		if( strpos( $msg, $errLast[ 'file' ] ) === false )
			$msg .= "\n" . $errLast[ 'file' ] . ':' . $errLast[ 'line' ];
		return( $seraph_accel_g_contProcGetSkipStatus = 'err:php:' . rawurlencode( $msg ) );
	}

	$http_response_code = http_response_code();
	if( $seraph_accel_g_sRedirLocation && $http_response_code === 200 )
		$http_response_code = 302;
	if( $http_response_code !== 200 )
	{
		$skipStatus = 'httpCode:' . $http_response_code;
		if( in_array( $http_response_code, array( 301, 302, 307, 308 ) ) )
		{
			if( !$seraph_accel_g_sRedirLocation )
			{
				foreach( headers_list() as $hdr )
				{
					if( preg_match( '@^\\s*Location\\s*:\\s*(\\S+)\\s*$@i', $hdr, $m ) )
					{
						$seraph_accel_g_sRedirLocation = $m[ 1 ];
						break;
					}
				}
			}

			if( $seraph_accel_g_sRedirLocation )
				$skipStatus .= ':' . rawurlencode( $seraph_accel_g_sRedirLocation );
		}

		return( $seraph_accel_g_contProcGetSkipStatus = $skipStatus );
	}

	if( is_404() )
		return( $seraph_accel_g_contProcGetSkipStatus = 'httpCode:404' );

	if( $seraph_accel_g_simpCacheMode === null && is_feed() )
		return( $seraph_accel_g_contProcGetSkipStatus = 'feed' );

	if( $seraph_accel_g_simpCacheMode === null && Gen::StrPosArr( $content, array( '</body>', '</BODY>' ) ) === false && Gen::StrPosArr( $content, array( '</head>', '</HEAD>' ) ) === false )
	{

		return( $seraph_accel_g_contProcGetSkipStatus = 'noHdrOrBody' );
	}

	return( $seraph_accel_g_contProcGetSkipStatus = false );
}

function MatchUserAgentExpressions( $userAgent, $aAgent, $aAgentPS = array() )
{
	foreach( $aAgent as $aa )
	{
		$bPS = false;
		foreach( $aAgentPS as $agentPS )
		{
			if( !@preg_match( $agentPS, $aa ) )
				continue;

			$bPS = true;
			break;
		}

		if( $bPS )
			continue;

		$matched = false;
		foreach( ExprConditionsSet_Parse( $aa ) as $a )
		{
			if( IsStrRegExp( $a[ 'expr' ] ) )
			{
				if( @preg_match( $a[ 'expr' ], $userAgent, $userAgentFoundVal ) )
					$userAgentFoundVal = count( $userAgentFoundVal ) > 1 ? $userAgentFoundVal[ 1 ] : $userAgentFoundVal[ 0 ];
				else
					$userAgentFoundVal = '';
			}
			else if( stripos( $userAgent, $a[ 'expr' ] ) !== false )
				$userAgentFoundVal = $userAgent;
			else
				$userAgentFoundVal = '';

			$matched = ExprConditionsSet_ItemOp( $a, $userAgentFoundVal );
			if( !$matched )
				break;
		}

		if( $matched )
			return( true );
	}

	return( false );
}

function ContProcIsCompatView( $settCache, $userAgent  )
{

	global $seraph_accel_g_contProcCompatView;

	if( $seraph_accel_g_contProcCompatView !== null )
		return( $seraph_accel_g_contProcCompatView );

	$compatView = false;

	return( $seraph_accel_g_contProcCompatView = $compatView );
}

function GetViewTypeUserAgent( $viewsDeviceGrp )
{
	return( 'Mozilla/99999.9 AppleWebKit/9999999.99 (KHTML, like Gecko) Chrome/999999.0.9999.99 Safari/9999999.99 Seraph-Accel-Agent/2.33.1 ' . implode( ' ', Gen::GetArrField( $viewsDeviceGrp, array( 'agents' ), array() ) ) );
}

function CorrectRequestScheme( &$serverArgs, $target = null )
{

	if( strtolower( ($serverArgs[ 'HTTPS' ]??'') ) == 'on' || ( $target == 'client' && strtolower( ($serverArgs[ 'HTTP_X_FORWARDED_PROTO' ]??'') ) == 'https' ) )
	{
		if( ($serverArgs[ 'REQUEST_SCHEME' ]??null) == 'http' && ($serverArgs[ 'SERVER_PORT' ]??null) == 80 )
			$serverArgs[ 'SERVER_PORT' ] = 443;
		$serverArgs[ 'REQUEST_SCHEME' ] = 'https';
	}
	else if( !($serverArgs[ 'REQUEST_SCHEME' ]??null) )
		$serverArgs[ 'REQUEST_SCHEME' ] = 'http';
}

function GetRequestHost( $serverArgs )
{
	return( strtolower( Net::GetRequestHost( $serverArgs ) ) );
}

function GetCurRequestUrl()
{
	$serverArgsTmp = Gen::ArrCopy( $_SERVER ); CorrectRequestScheme( $serverArgsTmp, 'client' );
	return( $serverArgsTmp[ 'REQUEST_SCHEME' ] . '://' . GetRequestHost( $serverArgsTmp ) . $serverArgsTmp[ 'REQUEST_URI' ] );
}

function AddCurPostArgs( &$args )
{
	foreach( $_POST as $argId => $argV )
		if( is_scalar( $argV ) )
			$args[ $argId ] = substr( ( string )$argV, 0, 100 );
}

function Queue_GetStgPrms( $dirQueue, $state )
{
	return( array( 'dirFilesPattern' => $dirQueue . '/' . $state . '/*.dat.gz', 'options' => array( 'countPerFirstChunk' => 100, 'cbSort' =>
		function( $item1, $item2 )
		{
			$iCmp = Gen::VarCmp( ($item1[ 'p' ]??null), ($item2[ 'p' ]??null) );
			if( $iCmp !== 0 )
				return( $iCmp );

			$iCmp = Gen::VarCmp( ($item1[ 't' ]??null), ($item2[ 't' ]??null) );
			if( $iCmp !== 0 )
				return( $iCmp );

			return( 0 );
		}
	) ) );
}

function Queue_IsPriorFirst( $siteId, $priority )
{
	$dirQueue = GetCacheDir() . '/q/' . $siteId;

	$lock = new Lock( 'l', $dirQueue );
	if( !$lock -> Acquire( 5 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return( false );
	}

	$res = false;

	foreach( array( 1, 0 ) as $state )
	{
		$a = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, $state ) );
		$b = Gen::GetArrField( current( $a -> slice( 0, 1 ) ), array( 'p' ), 0 ) == $priority;
		$a -> dispose();

		if( $b )
		{
			$res = true;
			break;
		}
	}

	$lock -> Release();
	return( $res );
}

function OnAsyncTask_QueueProcessItems( $args )
{
	$settGlobal = Plugin::SettGetGlobal();
	$settCacheGlobal = Gen::GetArrField( $settGlobal, array( 'cache' ), array() );

	$asyncMode = null;

	$nMaxItems = ($settCacheGlobal[ 'maxProc' ]??null);
	if( !$nMaxItems )
		$nMaxItems = 1;
	$nMaxItemsTotal = $nMaxItems;

	$procTmLim = Gen::GetArrField( Plugin::SettGet(), array( 'cache', 'procTmLim' ), 570 );

	$dirFileValues = PluginFileValues::GetDirVar( '' );

	$tmCur = microtime( true );

	foreach( glob( GetCacheDir() . '/qt/*.dat' ) as $fileTempQueue )
	{
		$data = Gen::UnserializeEx( @file_get_contents( $fileTempQueue ) );
		@unlink( $fileTempQueue );

		if( $data )
			CachePostPreparePageEx( null, Gen::GetArrField( $data, array( 'u' ), '' ), Gen::GetArrField( $data, array( 's' ), '' ), Gen::GetArrField( $data, array( 'p' ), 10 ), null, Gen::GetArrField( $data, array( 'h' ), array() ), Gen::GetArrField( $data, array( 't' ), 0.0 ) );
	}

	$pushQueueImmediately = null;
	$bDebug = Gen::GetArrField( $settGlobal, array( 'debug' ), false );

	$aRestartItem = array();

	$aCurItemsPrior = array();
	foreach( GetSiteIds() as $siteId )
	{
		$dirQueue = GetCacheDir() . '/q/' . $siteId;

		$lock = new Lock( 'l', $dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			continue;
		}

		$aProgress = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 1 ) );
		$aDone = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 2 ) );
		foreach( $aProgress -> slice( 0 ) as $id => $item )
		{
			$data = Gen::GetArrField( Gen::Unserialize( ($item[ 'd' ]??null) ), array( '' ), array() );

			$hrItemForce = Gen::S_OK;
			$tmDur = $tmCur - ( float )($item[ 't' ]??null);
			$fileCtl = ProcessCtlData_GetFullPath( ($data[ 'pc' ]??null) );
			if( $tmDur <= $procTmLim + 30 )
			{
				if( $tmDur > ( 30 ) && $fileCtl )
				{
					$ctlRes = ProcessCtlData_Get( $fileCtl, $isLive );

					if( $ctlRes === null )
						$hrItemForce = Gen::S_ABORTED;
					else if( Gen::GetArrField( $ctlRes, array( 'stage' ), '' ) )
					{
						if( !Gen::GetArrField( $ctlRes, array( 'finish' ) ) && !Gen::GetArrField( $ctlRes, array( 'remote' ) ) && !$isLive )
							$hrItemForce = Gen::E_INVALID_STATE;
					}
					else if( ( int )($item[ 'tp' ]??0) == 0 && $asyncMode != 'ec' && ($settGlobal[ 'asyncSmpOpt' ]??null) )
						$hrItemForce = Gen::E_INVALID_STATE;

				}
			}
			else
			{
				$ctlRes = ProcessCtlData_Get( $fileCtl, $isLive );

				if( Gen::GetArrField( $ctlRes, array( 'remote' ) ) )
				{
					if( $tmDur > 30 + 30 )
						$hrItemForce = Gen::S_TIMEOUT;
				}
				else if( !$isLive || ( $tmDur > 570 + 30 ) )
					$hrItemForce = Gen::E_TIMEOUT;
			}

			if( $hrItemForce == Gen::S_OK )
			{
				if( $nMaxItems > 0 )
					$nMaxItems --;
				$aCurItemsPrior[ ( int )($item[ 'p' ]??null) ] = true;
				continue;
			}

			if( $fileCtl )
				ProcessCtlData_DelSmart( $fileCtl, true );

			if( $hrItemForce != Gen::S_ABORTED )
			{
				if( Gen::HrFail( $hrItemForce ) )
				{
					if( ($data[ 'rdr' ]??0) < 3 )
					{

						$data[ 'rpt' ] = true;
						if( !isset( $data[ 'rdr' ] ) )
							$data[ 'rdr' ] = 0;
					}
				}
				else
				{
					if( ($data[ 'rdr' ]??0) < 5 )
					{

						$data[ 'rpt' ] = true;
						if( !isset( $data[ 'rdr' ] ) )
							$data[ 'rdr' ] = 0;
					}
				}
			}

			$data[ 'td' ] = $tmDur;
			$data[ 'hr' ] = $hrItemForce;

			$item[ 'd' ] = Gen::Serialize( $data );
			$item[ 'p' ] = -1000;
			$item[ 't' ] = $tmCur;

			unset( $aProgress[ $id ] );
			$aDone[ $id ] = $item;
		}

		{
			$aDoneNew = array();
			$nDone = 0;
			$nDoneErr = 0;
			$iconClr = null;

			for( $aDone -> end(); $aDone -> valid(); $aDone -> prev() )
			{
				$id = $aDone -> key();
				$item = $aDone -> current();
				$data = Gen::GetArrField( Gen::Unserialize( ($item[ 'd' ]??null) ), array( '' ), array() );

				if( $bDebug )
				{
					list( $iconClr, $state, $stateDsc, $duration ) = GetQueueItem_Done_Attrs( $data );
					unset( $state, $stateDsc, $duration );
				}

				$bKeepInDone = false;
				$bRepeat = false;
				if( $iconClr == 'error' )
				{
					if( $nDoneErr < 10 )
					{
						$bKeepInDone = true;
						$nDoneErr++;
					}
				}
				else
				{
					if( $nDone < 10 )
					{
						$bKeepInDone = true;
						$nDone++;
					}
				}

				if( ( $repeatVal = ($data[ 'rpt' ]??null) ) )
				{
					$bKeepInDone = true;

					if( $repeatVal === true )
						$bRepeat = true;
					else if( ( $tmCur - $repeatVal ) > 60 )
						$bRepeat = true;
					else
						$pushQueueImmediately = false;

					if( $bRepeat )
						$data[ 'rpt' ] = false;
					else if( $nMaxItems > 0 )
						$nMaxItems --;
				}

				$item[ 'd' ] = Gen::Serialize( $data );

				if( $bKeepInDone )
					Gen::ArrSplice( $aDoneNew, 0, 0, array( $id => $item ) );

				if( $bRepeat )
				{
					$item[ 's' ] = $siteId;
					$aRestartItem[ $id ] = $item;
				}

			}

			$aDone -> clear();
			$aDone -> setItems( $aDoneNew );

			unset( $aDoneNew, $id, $item, $data );
		}

		$aDone -> dispose(); $aProgress -> dispose(); $lock -> Release();
		unset( $aDone, $aProgress, $lock );
	}

	if( $aRestartItem )
	{
		foreach( $aRestartItem as $item )
		{
			$data = Gen::GetArrField( Gen::Unserialize( ($item[ 'd' ]??null) ), array( '' ), array() );
			$itemType = ( int )($item[ 'tp' ]??0);
			if( $itemType == 0 )
				CachePostPreparePageEx( ($data[ 'm' ]??null), ($data[ 'u' ]??null), ($item[ 's' ]??null), $item[ 'p' ], ($data[ 'p' ]??null), ($data[ 'h' ]??null), $data[ 'to' ], isset( $data[ 'rdr' ] ) ? ( $data[ 'rdr' ] + 1 ) : 0, ($data[ 'l' ]??null) );
			else
				CachePostPrepareObjEx( $itemType, ($data[ 'u' ]??null), ($item[ 's' ]??null), ( int )($data[ 'p' ]??null), $data, ( int )($data[ 'p' ]??null), ( float )($item[ 't' ]??null) );
		}
		unset( $item, $data, $itemType );

		$pushQueueImmediately = true;
	}

	if( $pushQueueImmediately !== null )
		CachePushQueueProcessor( true, $pushQueueImmediately, !$pushQueueImmediately );

	if( !$nMaxItems )
	{

		return;
	}

	$procInterval = ($settCacheGlobal[ 'procInterval' ]??null);
	if( $procInterval )
	{
		if( $nMaxItems < $nMaxItemsTotal )
			return;

		$procEndLastTime = intval( PluginFileValues::GetEx( $dirFileValues, 'pelt' ) );
		if( $tmCur - $procEndLastTime < $procInterval )
			return;
	}

	$aSiteItems = array();
	foreach( GetSiteIds() as $siteId )
	{
		$dirQueue = GetCacheDir() . '/q/' . $siteId;

		$aSiteItems[] = array( 's' => $siteId, 'a' => array() );

		if( PluginFileValues::GetEx( PluginFileValues::GetDirVar( $siteId ), 'qp' ) )
			continue;

		$lock = new Lock( 'l', $dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			continue;
		}

		$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 0 ) );
		$aSiteItems[ count( $aSiteItems ) - 1 ][ 'a' ] = $aInitial -> slice( 0, $nMaxItems );
		$aInitial -> dispose(); $lock -> Release();
		unset( $aInitial, $lock );
	}

	$items = array();
	if( count( $aSiteItems ) == 1 )
	{
		$siteItems = &$aSiteItems[ 0 ];
		foreach( $siteItems[ 'a' ] as $id => $item )
		{
			$item[ 's' ] = $siteItems[ 's' ];
			$items[ $id ] = $item;
		}
		unset( $id, $item, $siteItems );
	}
	else if( count( $aSiteItems ) > 1 )
	{
		$iCurSite = ( int )Gen::FileGetContents( GetCacheDir() . '/q/csi' );

		for( $iSiteTry = 0; $iSiteTry < $nMaxItems * count( $aSiteItems ); $iSiteTry++ )
		{
			if( $iCurSite >= count( $aSiteItems ) )
				$iCurSite = 0;

			if( count( $items ) == $nMaxItems )
				break;

			$siteItems = &$aSiteItems[ $iCurSite ];

			if( count( $siteItems[ 'a' ] ) )
			{
				foreach( array_splice( $siteItems[ 'a' ], 0, 1 ) as $id => $item )
				{
					$item[ 's' ] = $siteItems[ 's' ];
					$items[ $id ] = $item;
				}
			}

			unset( $id, $item, $siteItems );

			$iCurSite++;
		}

		Gen::FilePutContents( GetCacheDir() . '/q/csi', ( string )$iCurSite );
		unset( $iCurSite, $iSiteTry );
	}
	unset( $aSiteItems );

	if( !$items )
	{

		return;
	}

	$aSiteItemsProcess = array();
	foreach( $items as $id => $item )
		$aSiteItemsProcess[ $item[ 's' ] ][ $id ] = $item;
	unset( $items );

	$bProcQuotaReached = $aSiteItemsProcess && Stat_IsProcQuotaReached( $settGlobal );

	foreach( $aSiteItemsProcess as $siteId => $items )
	{
		if( $bProcQuotaReached )
		{

			{
				if( Wp::IsMultisite() )
					PluginOptions::SetBlogId( GetBlogIdFromSiteId( $siteId ) );
				$sett = Plugin::SettGet( Gen::CallFunc( 'seraph_accel_siteSettInlineDetach', array( $siteId ) ) );
				PluginOptions::UnsetBlogId();
			}

			if( !( Gen::GetArrField( $sett, array( 'cache', 'procEngn' ), 1 ) & 4 ) )
			{
				$dirQueue = GetCacheDir() . '/q/' . $item[ 's' ];

				$lock = new Lock( 'l', $dirQueue );
				if( $lock -> Acquire( 5 ) )
				{
					$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 0 ) );
					$aDone = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 2 ) );

					foreach( $items as $id => $item )
					{
						unset( $aInitial[ $id ] );

						$data = Gen::GetArrField( Gen::Unserialize( ($item[ 'd' ]??null) ), array( '' ), array() );
						{
							$data[ 'rpt' ] = $tmCur;
							if( !isset( $data[ 'rdr' ] ) )
								$data[ 'rdr' ] = 0;
							if( !isset( $data[ 'to' ] ) )
								$data[ 'to' ] = ( float )($item[ 't' ]??null);
							$data[ 'hr' ] = Gen::S_FALSE;
							$data[ 'r' ] = 'procQuotaReached';
						}
						$item[ 'd' ] = Gen::Serialize( $data );
						unset( $data );
						$aDone[ $id ] = $item;
					}

					$aInitial -> dispose(); $aDone -> dispose(); $lock -> Release();
					unset( $aInitial, $aDone );
				}
				else
					LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
				unset( $lock );

				continue;
			}
		}

		foreach( $items as $id => $item )
		{
			$prior = ( int )($item[ 'p' ]??null);

			if( isset( $aCurItemsPrior[ -480 ] ) && $prior > -480 )
				continue;

			$aCurItemsPrior[ $prior ] = true;

			Plugin::AsyncTaskPostEx( 'CacheProcessItem', ( int )($item[ 'tp' ]??0) == 0 && ( $asyncMode == 'ec' || ($settGlobal[ 'asyncSmpOpt' ]??null) ), array( 'id' => $id, 'siteId' => $item[ 's' ] ) );

		}
	}

}

function CacheInitQueueProcessor()
{
	$tmCur = time();

	{
		$time = $tmCur + ( 30 );
		$time -= $time % ( 30 );
		Plugin::AsyncFastTaskPost( 'QueueProcessItems', null, array( $time, 30 ), false, function( $args, $argsPrev ) { return( false ); } );
	}

	{
		$time = $tmCur + ( 120 );
		$time -= $time % ( 120 );
		Plugin::AsyncFastTaskPost( 'CheckPostProcess', null, array( $time, 24 * 60 * 60 ), false, function( $args, $argsPrev ) { return( false ); } );
	}
}

function CachePushQueueProcessor( $next = false, $immediately = false, $shortInterval = false )
{

	$procInterval = 0;
	if( $next && $immediately === false )
	{
		$settCacheGlobal = Gen::GetArrField( Plugin::SettGetGlobal(), array( 'cache' ), array() );
		$procInterval = $shortInterval ? ($settCacheGlobal[ 'procIntervalShort' ]??null) : ($settCacheGlobal[ 'procInterval' ]??null);
	}

	$dirFileValues = PluginFileValues::GetDirVar( '' );
	$time = time() + $procInterval;

	if( !is_bool( $immediately ) )
	{
		$timeLast = PluginFileValues::GetEx( $dirFileValues, 'qpin' );
		if( $timeLast && ( $time - $timeLast < $immediately ) )
			$procInterval = 99999;
	}
	else if( $next && ( $immediately || $shortInterval ) )
		PluginFileValues::SetEx( $dirFileValues, 'pelt', 0 );

	PluginFileValues::SetEx( $dirFileValues, 'qpin', $time );

	Plugin::AsyncFastTaskPost( 'QueueProcessItems', null, array( $time ), false, true );

	if( !$next && !Wp::IsCronEnabled()  )
		return;

	if( $procInterval <= 5 )
	{
		if( $procInterval )
			sleep( $procInterval );

			Plugin::AsyncTaskPush( 0 );
	}

}

function ContentProcess_IsAborted( $ctxProcess = null, $settCache = null )
{
	global $seraph_accel_g_prepPrms;

	if( $seraph_accel_g_prepPrms === null )
		return;

	if( ($ctxProcess[ 'mode' ]??0) & 4 )
		$procPauseInt = ($settCache[ 'procPauseInt' ]??null);
	else
		$procPauseInt = 0;

	return( !Gen::SliceExecTime( ($settCache[ 'procWorkInt' ]??null), $procPauseInt, 2,
		function()
		{
			global $seraph_accel_g_prepPrms;
			return( ProcessCtlData_IsAborted( ($seraph_accel_g_prepPrms[ 'pc' ]??null) ) );
		}
	) );
}

function ProcessCtlData_GetFullPath( $file = '' )
{
	if( $file === null )
		return( null );
	return( GetCacheDir() . '/pc' . ( $file ? ( '/' . Gen::GetFileName( $file ) ) : '' ) );
}

function ProcessCtlData_IsAborted( $fileCtl )
{
	if( !$fileCtl )
		return;

	$lock = new Lock( 'pl', GetCacheDir() );
	if( !$lock -> Acquire( 1 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 1 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return;
	}

	$res = !@file_exists( $fileCtl . '.dat' );
	$lock -> Release();
	return( $res );
}

function ProcessCtlData_Init( $fileCtlDir, $data )
{
	if( Gen::HrFail( Gen::MakeDir( $fileCtlDir, true ) ) )
		return( null );

	$fileCtl = @tempnam( $fileCtlDir, '' );
	if( !$fileCtl )
		return( null );

	if( !@file_put_contents( $fileCtl . '.dat', Gen::Serialize( $data ) ) )
	{
		@unlink( $fileCtl );
		return( null );
	}

	return( $fileCtl );
}

function ProcessCtlData_Del( $fileCtl )
{
	$lock = new Lock( 'pl', GetCacheDir() );
	if( !$lock -> Acquire( 1 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 1 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return;
	}

	@unlink( $fileCtl . '.dat' );
	@unlink( $fileCtl );
	$lock -> Release();
}

function ProcessCtlData_DelSmart( $fileCtl, $bClnDsc = null )
{
	if( $bClnDsc !== false && ( $ctlRes = ProcessCtlData_Get( $fileCtl ) ) )
	{

		if( $bClnDsc === null && Gen::GetArrField( $ctlRes, array( 'remote' ) ) )
		{
			$bClnDsc = true;
			if( $urlRemoteAbort = Gen::GetArrField( $ctlRes, array( 'remote', 'urlAbort' ) ) )
				Wp::RemotePost( $urlRemoteAbort, array( 'timeout' => 5, 'sslverify' => false ) );
		}

		if( $bClnDsc && ( $dscFile = Gen::GetArrField( $ctlRes, array( 'dscFile' ) ) ) )
		{
			$lock = new DscLockUpdater();
			if( $lock -> Acquire() )
			{
				@unlink( $dscFile . '.pp' );
				@unlink( $dscFile . '.p' );

				$lock -> Release();
			}
		}
	}

	ProcessCtlData_Del( $fileCtl );
}

function ProcessCtlData_Get( $fileCtl, &$isLive = null )
{
	$lock = new Lock( 'pl', GetCacheDir() );
	if( !$lock -> Acquire( 1 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 1 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return( Gen::E_FAIL );
	}

	if( Gen::FileContentExclusive_Open( $hFileCtl, $fileCtl ) !== Gen::E_BUSY )
	{
		if( !$hFileCtl )
		{
			$lock -> Release();
			return( null );
		}

		Gen::FileContentExclusive_Close( $hFileCtl );
		$isLive = false;
	}
	else
		$isLive = true;

	$data = @file_get_contents( $fileCtl . '.dat' );
	$data = is_string( $data ) ? Gen::UnserializeEx( $data ) : null;
	$lock -> Release();
	return( $data );
}

function ProcessCtlData_Update( $fileCtl, $data, $clearPrev = false, $lifeCtlOpenClose = null )
{
	if( !$fileCtl )
		return( true );

	$lock = new Lock( 'pl', GetCacheDir() );
	if( !$lock -> Acquire( 1 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 1 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return( false );
	}

	global $seraph_accel_g_hFileCtl;

	$dataPrev = @file_get_contents( $fileCtl . '.dat' );
	if( $dataPrev === false )
	{
		$lock -> Release();

		return( null );
	}

	if( $lifeCtlOpenClose === true )
	{
		Gen::FileContentExclusive_Open( $seraph_accel_g_hFileCtl, $fileCtl, false );
		if( !$seraph_accel_g_hFileCtl )
		{
			$lock -> Release();

			return( false );
		}
	}
	else if( $lifeCtlOpenClose === false )
		Gen::FileContentExclusive_Close( $seraph_accel_g_hFileCtl );

	if( !$dataPrev || $clearPrev )
		$dataPrev = array();
	else
		$dataPrev = Gen::UnserializeEx( $dataPrev );

	$res = Gen::FileWriteTmpAndReplace( $lock, $fileCtl . '.dat', Gen::Serialize( array_merge( $dataPrev, $data ) ) ) !== false;
	$lock -> Release();

	return( $res );
}

class ProcessQueueItemCtx
{
	public $item;
	public $data;
	public $fileCtl;

	public $id;
	public $siteId;
	public $dirQueue;
	public $procTmLim = 60 * 60 * 24;

	public $needLrn = false;

	public $skipStatus = null;
	public $warns = null;
	public $infos = array();
	public $requestRes = null;
	public $method = null;
	public $url = null;
	public $hdrs = null;
	public $hr = Gen::S_OK;
	public $httpCode = 200;

	public $immediatelyPushQueue = false;

	public $hdrsForRequest;
	public $tmFinish;
	public $urlRedir;

	public function __construct( $id, $siteId )
	{
		$this -> id = $id;
		$this -> siteId = $siteId;
		$this -> dirQueue = GetCacheDir() . '/q/' . $this -> siteId;
	}

	static function AdjustRequestUrl( $url, $tmStamp, array $prepArgs )
	{
		return( Net::UrlAddArgs( $url, array( 'seraph_accel_prep' => @base64_encode( @json_encode( array_merge( $prepArgs, array( 'nonce' => hash_hmac( 'md5', '' . $tmStamp, GetSalt() ), '_tm' => '' . $tmStamp ) ) ) ) ) ) );
	}

	static function MakeRequest( $asyncMode, $method, $url, $hdrs = array(), $timeout = 0 )
	{

		$prms = array( 'redirection' => 0, 'timeout' => $timeout, 'sslverify' => false, 'headers' => $hdrs );

		if( !$timeout )
		{
			if( OnAsyncTasksUseCmptNbr() )
				$prms[ 'timeout' ] = 5;
			else
			{

				$prms[ 'timeout' ] = 0.01;
				$prms[ 'blocking' ] = false;
			}
		}

		if( $asyncMode == 'loc' )
		{
			$prms[ 'local' ] = true;
			$prms[ 'headers' ] = array_merge( OnAsyncTasksSetNeededHdrs( $_SERVER, array() ), ( array )$hdrs );
		}

		return( Wp::RemoteRequest( $method, $url, $prms ) );
	}

	function PrepareRequest()
	{
		$prepArgs = array( 'pc' => $this -> data[ 'pc' ], 'p' => ( int )($this -> data[ 'p' ]??null) );
		if( ( int )($this -> item[ 'p' ]??null) == -480 )
			$prepArgs[ 'lrn' ] = ($this -> data[ 'l' ]??null);

		if( ($this -> item[ 'tp' ]??0) == 0 )
		{
			$this -> method = ( string )($this -> data[ 'm' ]??'GET');

			$this -> url = ProcessQueueItemCtx::AdjustRequestUrl( ($this -> data[ 'u' ]??null), $this -> item[ 't' ], $prepArgs );

			$this -> hdrs = ($this -> data[ 'h' ]??null);
			if( !is_array( $this -> hdrs ) )
				$this -> hdrs = array();

			$this -> hdrsForRequest = $this -> hdrs;
			Net::GetUrlWithoutProtoEx( $this -> url, $proto );
			if( strtolower( $proto ) == 'https' )
			{
				Net::RemoveHeader( $this -> hdrsForRequest, 'Upgrade-Insecure-Requests' );
				Net::RemoveHeader( $this -> hdrsForRequest, 'Ssl' );

			}

			Net::RemoveHeader( $this -> hdrsForRequest, 'Accept-Encoding' );
			Net::RemoveHeader( $this -> hdrsForRequest, 'Cloud-Protector-Client-Ip' );

			unset( $proto );

		}

		ProcessCtlData_Update( $this -> fileCtl, array( 'queue' => array( 'id' => $this -> id, 'siteId' => $this -> siteId, 'hdrsForRequest' => $this -> hdrsForRequest ) ), true );
	}

	function WaitForEndRequest()
	{
		$this -> tmFinish = microtime( true );

		{
			$sett = Plugin::SettGet();
			if( ($sett[ 'debugInfo' ]??null) )
				$this -> infos[ LocId::Pack( 'HdrsForRequest' ) ] = PackKvArrInfo( $this -> hdrsForRequest );
		}

		$ctlRes = ProcessCtlData_Get( $this -> fileCtl, $isLive );
		if( Gen::GetArrField( $ctlRes, array( 'stage' ) ) )
		{

			for( ;; )
			{

				$this -> tmFinish = microtime( true );
				if( $this -> tmFinish - $this -> item[ 't' ] > $this -> procTmLim )
				{
					$this -> hr = Gen::E_TIMEOUT;
					$this -> requestRes = null;
					break;
				}

				if( is_int( $ctlRes ) )
				{
					$this -> hr = $ctlRes;
					$this -> requestRes = null;
					break;
				}

				if( $ctlRes === null )
				{
					$this -> hr = Gen::S_ABORTED;
					$this -> requestRes = null;
					break;
				}

				if( Gen::GetArrField( $ctlRes, array( 'finish' ) ) )
				{
					$this -> skipStatus = Gen::GetArrField( $ctlRes, array( 'skip' ) );
					$this -> hr = $this -> skipStatus ? ( Gen::StrStartsWith( $this -> skipStatus, 'err:' ) ? Gen::E_FAIL : Gen::S_FALSE ) : Gen::S_OK;
					$this -> warns = Gen::GetArrField( $ctlRes, array( 'warns' ), array() );
					Gen::ArrSplice( $this -> infos, count( $this -> infos ), 0, Gen::GetArrField( $ctlRes, array( 'infos' ), array() ) );
					break;
				}

				if( Gen::GetArrField( $ctlRes, array( 'remote' ) ) )
					return( false );

				if( !$isLive )
				{
					$this -> hr = Gen::E_INVALID_STATE;
					$this -> requestRes = null;
					break;
				}

				sleep( 1 );

				$ctlRes = ProcessCtlData_Get( $this -> fileCtl, $isLive );
			}
		}
		else
		{
			if( ProcessCtlData_IsAborted( $this -> fileCtl ) )
			{
				$this -> hr = Gen::S_ABORTED;
				$this -> httpCode = null;
				$this -> requestRes = null;
			}
			else if( $this -> httpCode && $this -> httpCode != 500 )
			{
				if( ( $this -> httpCode == 524 || $this -> httpCode == 522 || $this -> httpCode == 504 || $this -> httpCode == 503 ) && ($this -> data[ 'rdr' ]??0) < 4 )
				{

					$this -> data[ 'rpt' ] = true;
					if( !isset( $this -> data[ 'rdr' ] ) )
						$this -> data[ 'rdr' ] = 0;
					$this -> immediatelyPushQueue = true;

				}

				$this -> hr = Gen::HrSuccFromFail( $this -> hr );
			}
		}

		$this -> urlRedir = $this -> requestRes ? trim( Net::GetHeaderFromWpRemoteRequestRes( $this -> requestRes, 'location' ) ) : null;
		if( !$this -> urlRedir && $this -> skipStatus && preg_match( '@^httpCode\\:(?:301|302|307|308)\\:@', $this -> skipStatus ) )
			$this -> urlRedir = rawurldecode( substr( $this -> skipStatus, 13 ) );

		if( $this -> urlRedir && $this -> urlRedir != ($this -> data[ 'u' ]??null) )
		{
			$this -> urlRedir = ProcessQueueItemCtx::ClearUrlProcessingArgs( $this -> urlRedir, true );
			if( Gen::StrStartsWith( $this -> urlRedir, '//' ) )
			{
				GetUrlWithoutProtoEx( $this -> url, $proto );
				$this -> urlRedir = $proto . ':' . $this -> urlRedir;
				unset( $proto );
			}
			else if( strpos( $this -> urlRedir, '://' ) === false )
				$this -> urlRedir = Net::GetSiteAddrFromUrl( $this -> url, true ) . $this -> urlRedir;

			if( CacheOpUrl_ParseUrl( $this -> urlRedir ) === $this -> siteId )
				if( ( int )($this -> item[ 'p' ]??null) !== 10 )
					if( ( $redirIdx = ($this -> data[ 'rdr' ]??0) ) < 5 )
						if( CachePostPreparePageEx( ($this -> data[ 'm' ]??null), $this -> urlRedir, $this -> siteId, ( int )($this -> item[ 'p' ]??null), ($this -> data[ 'p' ]??null), $this -> hdrs, $this -> data[ 'to' ], $redirIdx + 1, ($this -> data[ 'l' ]??null) ) )
							$this -> immediatelyPushQueue = true;
		}

		return( true );
	}

	function Finish()
	{
		$this -> data[ 'td' ] = $this -> tmFinish - $this -> item[ 't' ];

		if( $this -> hr != Gen::S_OK && !$this -> skipStatus && $this -> httpCode )
			$this -> skipStatus = 'httpCode:' . $this -> httpCode;

		if( $this -> skipStatus )
		{
			if( Gen::StrStartsWith( $this -> skipStatus, 'httpCode:' ) && $this -> urlRedir && strlen( $this -> skipStatus ) === 12 )
				$this -> skipStatus .= ':' . rawurlencode( $this -> urlRedir );

			$this -> data[ 'hr' ] = ( $this -> hr = Gen::StrStartsWith( $this -> skipStatus, 'err:' ) ? Gen::E_FAIL : Gen::S_FALSE );
			$this -> data[ 'r' ] = $this -> skipStatus;

			if( $this -> skipStatus == 'alreadyProcessing' || $this -> skipStatus == 'lrnNeed' )
			{

				$this -> data[ 'rpt' ] = true;
				$this -> immediatelyPushQueue = true;

			}
			else if( Gen::StrStartsWith( $this -> skipStatus, 'engineRemote' ) && !( $this -> skipStatus == 'engineRemoteAccessDenied' || $this -> skipStatus == 'engineRemoteNoLicense' ) )
			{
				if( ($this -> data[ 'rdr' ]??0) < 1000000 )
				{

					$this -> data[ 'rpt' ] = $this -> tmFinish;
					if( !isset( $this -> data[ 'rdr' ] ) )
						$this -> data[ 'rdr' ] = 0;
					$this -> immediatelyPushQueue = true;
				}
			}
			else if( Gen::StrStartsWith( $this -> skipStatus, 'lrnNeed:' ) )
				$this -> needLrn = substr( $this -> skipStatus, 8 );
		}
		else if( $this -> hr != Gen::S_OK )
		{
			$this -> data[ 'hr' ] = $this -> hr;
			if( is_wp_error( $this -> requestRes ) )
				$this -> data[ 'r' ] = rawurlencode( $this -> requestRes -> get_error_message() ) . ':' . rawurlencode( LocId::Pack( 'RequestHeadersTrace_%1$s', null, array( strip_tags( str_replace( array( '<br>' ), array( "\n" ), GetHeadersResString( $this -> hdrsForRequest ) ) ) ) ) );
			if( $this -> skipStatus )
				$this -> data[ 'r' ] = $this -> skipStatus;
		}

		$priorOrig = ( int )($this -> item[ 'p' ]??null);

		if( $this -> needLrn )
		{
			{
				$lock = new Lock( 'l', $this -> dirQueue );
				if( !$lock -> Acquire( 5 ) )
				{
					LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
					return;
				}

				$aProgress = new ArrayOnFiles( Queue_GetStgPrms( $this -> dirQueue, 1 ) );
				unset( $aProgress[ $this -> id ] );
				$aProgress -> dispose();

				$lock -> Release();
				unset( $aProgress, $lock );
			}

			CachePostPreparePageEx( ($this -> data[ 'm' ]??null), ($this -> data[ 'u' ]??null), $this -> siteId, -480, ($this -> data[ 'p' ]??null), $this -> hdrs, $this -> data[ 'to' ], null, $this -> needLrn );
			$this -> immediatelyPushQueue = true;
		}
		else
		{
			if( $this -> hr == Gen::S_OK && $this -> warns )
				$this -> data[ 'w' ] = $this -> warns;
			if( $this -> infos )
				$this -> data[ 'i' ] = $this -> infos;

			if( isset( $this -> data[ 'hr' ] ) && $this -> data[ 'hr' ] != Gen::S_OK && $this -> urlRedir && $this -> urlRedir == ($this -> data[ 'u' ]??null) )
			{
				$this -> data[ 'hr' ] = ( $this -> hr = Gen::E_FAIL );
				$this -> data[ 'r' ] = 'redirectToItself';
			}

			{
				$lock = new Lock( 'l', $this -> dirQueue );
				if( !$lock -> Acquire( 5 ) )
				{
					LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
					return;
				}

				$aProgress = new ArrayOnFiles( Queue_GetStgPrms( $this -> dirQueue, 1 ) );
				$aDone = new ArrayOnFiles( Queue_GetStgPrms( $this -> dirQueue, 2 ) );
				{
					$dataExtUpdated = $aProgress[ $this -> id ];
					if( $dataExtUpdated )
					{
					    if( $dataExtUpdated = Gen::GetArrField( Gen::Unserialize( ($dataExtUpdated[ 'd' ]??null) ), array( '' ), array() ) )
						{
					        if( $repeatVal = ($dataExtUpdated[ 'rpt' ]??null) )
							{
								$this -> data[ 'rpt' ] = $repeatVal;
								$this -> immediatelyPushQueue = true;

							}

							$this -> data[ 'l' ] = ($dataExtUpdated[ 'l' ]??null);
						}

					    unset( $dataExtUpdated );
					}
				}

				$this -> item[ 't' ] = $this -> tmFinish;
				$this -> item[ 'p' ] = -1000;
				$this -> item[ 'd' ] = Gen::Serialize( $this -> data );

				unset( $aProgress[ $this -> id ] );
				$aDone[ $this -> id ] = $this -> item;

				$aProgress -> dispose(); $aDone -> dispose(); $lock -> Release();
				unset( $aProgress, $aDone, $lock );
			}
		}

		ProcessCtlData_Del( $this -> fileCtl );

		PluginFileValues::SetEx( PluginFileValues::GetDirVar( '' ), 'pelt', ( int )$this -> tmFinish );

		CachePushQueueProcessor( true, $this -> immediatelyPushQueue, $this -> hr != Gen::S_OK && Gen::HrSucc( $this -> hr ) );

	}

	static function ClearUrlProcessingArgs( $url, $htmlDecode = false )
	{
		if( $htmlDecode )
			$url = str_replace( '&#038;', '&', $url );

		$args = Net::UrlExtractArgs( $url );

		unset( $args[ 'seraph_accel_prep' ] );

		if( isset( $args[ 'seraph_accel_at' ] ) )
		{
			unset( $args[ 'seraph_accel_at' ] );
			unset( $args[ 'rt' ] );
			unset( $args[ 'nonce' ] );
		}

		return( Net::UrlAddArgsEx( $url, $args ) );

	}

}

function PackKvArrInfo( $a )
{
	if( !$a )
		return( null );
	return( Gen::ArrMap( $a, function( $k, $v ) { return( LocId::Pack( 'NameToDetails_%1$s%2$s', null, array( ( string )$k, is_string( $v ) ? $v : json_encode( $v ) ) ) ); } ) );
}

function _CacheProcessItem_RunSmpOpt( $asyncMode, $url )
{

	$tmStamp = microtime( true );
	$res = ProcessQueueItemCtx::MakeRequest( $asyncMode, 'GET', Net::UrlAddArgs( Plugin::AsyncTaskPushGetUrlEx( $url, 'O', $tmStamp ), array( 'nonce' => hash_hmac( 'md5', Plugin::AsyncTaskPushGetTimerun( $tmStamp ), GetSalt() ) ) ), array(  ) );

	return( $res );
}

function OnAsyncTask_CacheProcessItem( $args )
{

	$ctx = new ProcessQueueItemCtx( ($args[ 'id' ]??null), Gen::SanitizeId( ($args[ 'siteId' ]??null) ) );
	if( !$ctx -> id || !$ctx -> siteId )
		return;

	$ctx -> item = null;
	{
		$lock = new Lock( 'l', $ctx -> dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			return;
		}

		$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $ctx -> dirQueue, 0 ) );
		$ctx -> item = $aInitial[ $ctx -> id ];

		$aInitial -> dispose(); $lock -> Release();
		unset( $aInitial, $lock );
	}

	if( !$ctx -> item )
		return;

	$ctx -> data = Gen::GetArrField( Gen::Unserialize( ($ctx -> item[ 'd' ]??null) ), array( '' ), array() );
	if( !$ctx -> data )
		return;

	{ if( !isset( $ctx -> data[ 'p' ] ) ) $ctx -> data[ 'p' ] = ( int )($ctx -> item[ 'p' ]??null); }

	$ctx -> procTmLim = Gen::GetArrField( Plugin::SettGet(), array( 'cache', 'procTmLim' ), 570 );
	Gen::SetTimeLimit( $ctx -> procTmLim + 30 );

	$fileCtlDir = ProcessCtlData_GetFullPath();
	if( !( $ctx -> fileCtl = ProcessCtlData_Init( $fileCtlDir, array() ) ) )
	{
		$ctx -> data[ 'td' ] = 0;
		$ctx -> data[ 'hr' ] = Gen::E_FAIL;
		$ctx -> data[ 'r' ] = 'init:Can\'t modify files in \'' . $fileCtlDir . '\'';

		$ctx -> item[ 'd' ] = Gen::Serialize( $ctx -> data );

		$lock = new Lock( 'l', $ctx -> dirQueue );
		if( $lock -> Acquire( 5 ) )
		{
			$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $ctx -> dirQueue, 0 ) );
			$aDone = new ArrayOnFiles( Queue_GetStgPrms( $ctx -> dirQueue, 2 ) );

			unset( $aInitial[ $ctx -> id ] );
			$aDone[ $ctx -> id ] = $ctx -> item;

			$aInitial -> dispose(); $aDone -> dispose();

			$lock -> Release();
		}
		else
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		unset( $aInitial, $aDone, $lock );

		return;
	}
	unset( $fileCtlDir );

	$ctx -> data[ 'pc' ] = Gen::GetFileName( $ctx -> fileCtl );
	$ctx -> data[ 'to' ] = ( float )($ctx -> item[ 't' ]??null);
	$ctx -> item[ 't' ] = microtime( true );
	$ctx -> item[ 'd' ] = Gen::Serialize( $ctx -> data );

	{
		$lock = new Lock( 'l', $ctx -> dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			return;
		}

		$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $ctx -> dirQueue, 0 ) );
		$aProgress = new ArrayOnFiles( Queue_GetStgPrms( $ctx -> dirQueue, 1 ) );

		$ok = true;
		if( $aInitial -> unsetItem( $ctx -> id ) === false )
			$ok = false;
		if( $ok && $aProgress -> setItem( $ctx -> id, $ctx -> item ) === false )
			$ok = false;

		$aInitial -> dispose(); $aProgress -> dispose();

		if( !$ok )
		{
			ProcessCtlData_Del( $ctx -> fileCtl );
			$lock -> Release();
			return;
		}

		$lock -> Release();
		unset( $aInitial, $aProgress, $lock );
	}

	$itemType = ( int )($ctx -> item[ 'tp' ]??0);
	if( $itemType == 0 )
	{
		$settGlobal = Plugin::SettGetGlobal();

		$asyncMode = null;

		$ctx -> PrepareRequest();

		{
			$ctx -> requestRes = ProcessQueueItemCtx::MakeRequest( $asyncMode, $ctx -> method, $ctx -> url, $ctx -> hdrsForRequest, 30 );

			$ctx -> hr = Net::GetHrFromWpRemoteGet( $ctx -> requestRes, true );
			$ctx -> httpCode = Net::GetResponseCodeFromHr( $ctx -> hr );

		}
	}
	else
	{
		$ctx -> PrepareRequest();

		global $seraph_accel_g_prepPrms;

		$seraph_accel_g_prepPrms = array( 'pc' => $ctx -> fileCtl, 'p' => ( int )($ctx -> item[ 'p' ]??null) );
		$sett = Plugin::SettGet();
		$ctxProcess = &GetContentProcessCtx( $_SERVER, $sett );
		$skipStatus = '';

		ProcessCtlData_Update( ($seraph_accel_g_prepPrms[ 'pc' ]??null), array( 'stage' => 'get' ) );

			$skipStatus = ContentProcess_ItemType( $itemType, $ctx -> data, $ctxProcess, $sett );

		ProcessCtlData_Update( ($seraph_accel_g_prepPrms[ 'pc' ]??null), array_merge( array( 'finish' => true, 'skip' => $skipStatus, 'warns' => Gen::LastWarnDscs_Get() ), ($sett[ 'debugInfo' ]??null) ? array( 'infos' => array( LocId::Pack( 'ProcStat' ) => PackKvArrInfo( ($ctxProcess[ 'stat' ]??null) ) ) ) : array() ) );

		unset( $ctxProcess );
		unset( $seraph_accel_g_prepPrms );
	}

	if( $ctx -> WaitForEndRequest() )
		$ctx -> Finish();
}

function GetHeadersResString( $hdrs )
{
	$res = '';
	foreach( $hdrs as $hdrId => $hdrVals )
	{
		if( !is_array( $hdrVals ) )
			$hdrVals = array( $hdrVals );

		foreach( $hdrVals as $hdrVal )
		{
			if( $res )
				$res .= '<br>';
			$res .= Ui::Tag( 'em', htmlspecialchars( $hdrId ) ) . ': ' . htmlspecialchars( $hdrVal );
		}
	}

	return( $res );
}

function CacheInitQueueTable( $force = false )
{
	$data = Plugin::DataGet();

	$dbVer = Gen::GetArrField( $data, 'queueDbVer', 0 );
	if( !$force && $dbVer == QUEUE_DB_VER )
		return;

	Gen::SetArrField( $data, 'queueDbVer', QUEUE_DB_VER );
	Plugin::DataSet( $data );

	if( $dbVer && $dbVer < 4 )
	{
		$nRowsChunk = 100;
		$dbtran = new Lock( 'ql', GetCacheDir() );
		if( $dbtran -> Acquire( 300 ) )
		{
			$run = true;
			$tmStart = time();

			foreach( array( 2, 1, 0 ) as $state )
			{
				for( $i = 0; ; $i++ )
				{
					$items = DbTbl::GetRows( Db::GetTblPrefix( 'seraph_accel_queue' ), null, array( $i * $nRowsChunk, $nRowsChunk ), array( 'state' => $state ) );
					if( !$items )
						break;

					foreach( $items as $itemFromDb )
					{
						$id = @hex2bin( ($itemFromDb[ 'id' ]??null) );
						$siteId = ($itemFromDb[ 'site_id' ]??null);
						if( !$siteId )
							$siteId = 'm';

						$item = array( 'p' => ( int )($itemFromDb[ 'prior' ]??null), 't' => ( float )($itemFromDb[ 'tm' ]??null), 'd' => ($itemFromDb[ 'data' ]??null) );

						{
							$dirQueue = GetCacheDir() . '/q/' . $siteId;
							$lock = new Lock( 'l', $dirQueue );
							if( $lock -> Acquire( 5 ) )
							{
								$a = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, $state ) );
								$a[ $id ] = $item;
								$a -> dispose(); unset( $a );

								$lock -> Release();
							}
							else
								LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
							unset( $lock );
						}

						if( time() - $tmStart > 10 )
						{
							$run = false;
							break;
						}
					}

					if( !$run )
						break;
				}

				if( !$run )
					break;
			}

			DbTbl::DeleteRows( Db::GetTblPrefix( 'seraph_accel_queue' ) );
			$dbtran -> Release();
		}
	}
}

function GetViewDeviceGrpNameFromData( $viewsDeviceGrp )
{
	$viewName = ($viewsDeviceGrp[ 'name' ]??null);
	if( !$viewName )
		$viewName = 'id:' . ($viewsDeviceGrp[ 'id' ]??null);
	return( $viewName );
}

function _CachePostPreparePageEx_StopAndRepeat( $aProgress, $id, $repeatVal = null, $data = null )
{
	$item = $aProgress[ $id ];
	if( !$item )
		return;

	$itemInProgressData = Gen::GetArrField( Gen::Unserialize( ($item[ 'd' ]??null) ), array( '' ), array() );

	if( ($itemInProgressData[ 'rpt' ]??null) || !( $fileCtl = ProcessCtlData_GetFullPath( ($itemInProgressData[ 'pc' ]??null) ) ) )
		return;

	ProcessCtlData_DelSmart( $fileCtl );

	if( $data )
		$itemInProgressData = array_merge( $data, $itemInProgressData );
	if( $repeatVal )
		$itemInProgressData[ 'rpt' ] = $repeatVal;

	$item[ 'd' ] = Gen::Serialize( $itemInProgressData );
	$aProgress[ $id ] = $item;
}

function CachePostPreparePageEx( $method , $url, $siteId, $priority, $priorityInitiator, $headers = null, $time = null, $retryIdx = null, $lrnId = null )
{

	if( !$url )
		return( false );

	if( $priority == -480 && !$lrnId )
		return( false );

	if( $priorityInitiator === null )
		$priorityInitiator = $priority;

	$settCache = Gen::GetArrField( Plugin::SettGet(), array( 'cache' ), array() );

	if( $time === null )
		$time = microtime( true );

	if( !is_array( $headers ) )
		$headers = array();

	$id = $url . $priorityInitiator;

	foreach( $headers as $header => $headerVal )
	{
		$headerVal = $header . ( is_array( $headerVal ) ? implode( '', $headerVal ) : $headerVal );
		$id .= $headerVal;

	}
	$id = md5( $id, true );

	$viewName = null;
	if( $viewsDeviceGrp = GetCacheViewDeviceGrp( $settCache, strtolower( isset( $headers[ 'X-Seraph-Accel-Postpone-User-Agent' ] ) ? $headers[ 'X-Seraph-Accel-Postpone-User-Agent' ] : ($headers[ 'User-Agent' ]??'') ) ) )
		$viewName = GetViewDeviceGrpNameFromData( $viewsDeviceGrp );

	$dirQueue = GetCacheDir() . '/q/' . $siteId;

	if( $priority == 10 && $retryIdx === null )
	{
		$count = 0;
		{
			$lock = new Lock( 'l', $dirQueue );
			if( $lock -> Acquire( 5 ) )
			{
				$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 0 ) );
				$count = $aInitial -> count();
				$aInitial -> dispose();

				$lock -> Release();
			}
			else
				LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );

			unset( $aInitial, $lock );
		}

		if( $count > 1000 )
		{

			return( null );
		}
	}

	$data = array( 'p' => $priorityInitiator, 'u' => $url, 'h' => $headers, 'v' => $viewName );
	if( $method && $method != 'GET' )
		$data[ 'm' ] = $method;
	if( $retryIdx )
		$data[ 'rdr' ] = $retryIdx;
	if( $lrnId )
		$data[ 'l' ] = $lrnId;

	{
		$lock = new Lock( 'l', $dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			return( false );
		}

		$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 0 ) );
		$aProgress = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 1 ) );
		$aDone = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 2 ) );

		unset( $aDone[ $id ] );

		$res = false;
		if( !isset( $aProgress[ $id ] ) )
		{
			$aInitial -> setItem( $id, array( 'p' => $priority, 't' => $time, 'd' => Gen::Serialize( $data ) ), 'noSetIfExists' );
			$res = true;
		}

		if( $priority !== 10 )
		{
			_CachePostPreparePageEx_StopAndRepeat( $aProgress, $id, true, $data );

		}

		$aInitial -> dispose(); $aProgress -> dispose(); $aDone -> dispose(); $lock -> Release();
		unset( $aInitial, $aProgress, $aDone, $lock );
	}

	return( $res );
}

function CachePostSkippedPageEx( $skipStatus, $method , $url, $siteId, $priority, $priorityInitiator, $headers = null, $time = null )
{

	if( !$url )
		return( false );

	if( $priorityInitiator === null )
		$priorityInitiator = $priority;

	$settCache = Gen::GetArrField( Plugin::SettGet(), array( 'cache' ), array() );

	if( $time === null )
		$time = microtime( true );

	if( !is_array( $headers ) )
		$headers = array();

	$id = $url . $priorityInitiator;

	foreach( $headers as $header => $headerVal )
	{
		$headerVal = $header . ( is_array( $headerVal ) ? implode( '', $headerVal ) : $headerVal );
		$id .= $headerVal;

	}
	$id = md5( $id, true );

	$viewName = null;
	if( $viewsDeviceGrp = GetCacheViewDeviceGrp( $settCache, strtolower( isset( $headers[ 'X-Seraph-Accel-Postpone-User-Agent' ] ) ? $headers[ 'X-Seraph-Accel-Postpone-User-Agent' ] : ($headers[ 'User-Agent' ]??'') ) ) )
		$viewName = GetViewDeviceGrpNameFromData( $viewsDeviceGrp );

	$dirQueue = GetCacheDir() . '/q/' . $siteId;

	$data = array( 'p' => $priorityInitiator, 'u' => $url, 'h' => $headers, 'v' => $viewName );
	if( $method && $method != 'GET' )
		$data[ 'm' ] = $method;

	{
		$data[ 'td' ] = 0;
		$data[ 'hr' ] = Gen::S_FALSE;
		$data[ 'r' ] = $skipStatus;

		$item = array( 'p' => -1000, 't' => $time, 'd' => Gen::Serialize( $data ) );
	}

	{
		$lock = new Lock( 'l', $dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			return( false );
		}

		$aDone = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 2 ) );

		$aDone[ $id ] = $item;

		$aDone -> dispose(); $lock -> Release();
		unset( $aInitial, $aProgress, $aDone, $lock );
	}

	return( true );
}

function QueueItem_SetSelfLearn( $id, $siteId, $lrnId )
{
	$dirQueue = GetCacheDir() . '/q/' . $siteId;

	$lock = new Lock( 'l', $dirQueue );
	if( !$lock -> Acquire( 5 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return( false );
	}

	$aProgress = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 1 ) );

	$res = false;
	if( $item = $aProgress[ $id ] )
	{
		$data = Gen::GetArrField( Gen::Unserialize( ($item[ 'd' ]??null) ), array( '' ), array() );
		$data[ 'l' ] = $lrnId;

		$item[ 'p' ] = -480;

		$item[ 'd' ] = Gen::Serialize( $data );
		if( $aProgress -> setItem( $id, $item ) )
			$res = true;
	}

	$aProgress -> dispose();
	$lock -> Release();
	return( $res );
}

function CachePostPrepareObjEx( $type, $addr, $siteId, $priority, $data = array(), $priorityInitiator = null, $time = null )
{

	if( !$addr )
		return( false );

	if( $priorityInitiator === null )
		$priorityInitiator = $priority;

	$settCache = Gen::GetArrField( Plugin::SettGet(), array( 'cache' ), array() );

	if( $time === null )
		$time = microtime( true );

	$id = ( string )$type . $addr . $priorityInitiator;
	$id = md5( $id, true );

	$dirQueue = GetCacheDir() . '/q/' . $siteId;

	$data = array_merge( $data, array( 'p' => $priorityInitiator, 'u' => $addr ) );

	{
		$lock = new Lock( 'l', $dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			return( false );
		}

		$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 0 ) );
		$aDone = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 2 ) );

		unset( $aDone[ $id ] );

		$res = false;
		{
			$aInitial[ $id ] = array( 'tp' => $type, 'p' => $priority, 't' => $time, 'd' => Gen::Serialize( $data ) );
			$res = true;
		}

		$aInitial -> dispose(); $aDone -> dispose(); $lock -> Release();
		unset( $aInitial, $aDone, $lock );
	}

	return( $res );
}

function CacheQueueDelete( $siteId )
{
	$res = true;
	foreach( ( $siteId ? array( $siteId ) : GetSiteIds() ) as $siteIdEnum )
	{
		$dirQueue = GetCacheDir() . '/q/' . $siteIdEnum;

		$lock = new Lock( 'l', $dirQueue );
		if( !$lock -> Acquire( 5 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			$res = false;
			continue;
		}

		$aInitial = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 0 ) );
		$aDone = new ArrayOnFiles( Queue_GetStgPrms( $dirQueue, 2 ) );

		$aInitial -> clear();
		$aDone -> clear();

		$aInitial -> dispose(); $aDone -> dispose(); $lock -> Release();
		unset( $aInitial, $aDone, $lock );
	}

	return( $res );
}

function ExtContents_Local_GetIdxPrms( $dir )
{
	return( array( 'dirFilesPattern' => $dir . '/i/*.dat.gz' ) );
}

function ExtContents_Local_CacheGet( $siteCacheDir, $extCacheId )
{
	$file = null;
	$cont = null;

	$cacheDirExtObj = $siteCacheDir . '/eo';

	$lock = new Lock( $cacheDirExtObj . '/l', false );
	if( $lock -> Acquire( 2 ) )
	{
		$aIdx = new ArrayOnFiles( ExtContents_Local_GetIdxPrms( $cacheDirExtObj ) );

		$contId = $aIdx[ $extCacheId ];

		if( is_string( $contId ) )
		{
			foreach( glob( $cacheDirExtObj . '/' . bin2hex( $contId ) . '.*', GLOB_NOSORT ) as $file )
				break;

			if( $file && ( $tmFile = @filemtime( $file ) ) !== false )
			{
				if( $tmFile > time() )
				{
					$cont = @file_get_contents( $file );
					$file = Gen::GetFileName( $file );
				}
				else
				{
					@unlink( $file );
					$file = null;

					unset( $aIdx[ $extCacheId ] );
				}
			}
			else
				unset( $aIdx[ $extCacheId ] );
		}

		$aIdx -> dispose();
		unset( $aIdx );

		$lock -> Release();
	}
	else
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 2 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );

	return( array( $file, $cont ) );
}

function ExtContents_Local_CacheSet( $siteCacheDir, $extCacheId, $fileType, $contCacheTtl, $contId, $contCache )
{
	$cacheDirExtObj = $siteCacheDir . '/eo';

	$lock = new Lock( $cacheDirExtObj . '/l', false );

	if( !$lock -> Acquire( 2 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 2 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return;
	}

	Gen::FileWriteTmpAndReplace( $lock, Gen::GetFileDir( $lock -> GetFileName() ) . '/' . bin2hex( $contId ) . '.' . $fileType, $contCache, time() + $contCacheTtl );

	{
		$aIdx = new ArrayOnFiles( ExtContents_Local_GetIdxPrms( $cacheDirExtObj ) );

		$aIdx[ $extCacheId ] = $contId;

		$aIdx -> dispose();
		unset( $aIdx );
	}

	$lock -> Release();
}

function ExtContents_Local_CacheClean( $siteCacheDir, $tm, $tmCur, $cbIsAborted )
{

	$ctx = new AnyObj();
	$ctx -> tm = $tm;
	$ctx -> tmCur = $tmCur;
	$ctx -> cbIsAborted = $cbIsAborted;

	$bAborted = false;

	if( Gen::DirEnum( $siteCacheDir . '/eo', $ctx,
		function( $path, $item, &$ctx )
		{
			if( @call_user_func( $ctx -> cbIsAborted ) )
				return( false );

			$path = $path . '/' . $item;
			if( @is_dir( $path ) || !Gen::GetFileExt( $item ) )
				return;

			$tmFile = @filectime( $path );
			if( $tmFile !== false )
			{
				if( $tmFile < $ctx -> tm )
					@unlink( $path );
				else if( ( $tmFile = @filemtime( $path ) ) !== false && $tmFile < $ctx -> tmCur )
					@unlink( $path );
			}
		}
	, true ) === false )
	{
		$bAborted = true;
	}

	return( !$bAborted );
}

function GetExtContents( &$ctxProcess, $url, &$contMimeType = null, $userAgentCmn = true, $timeout = 30, $rememberServerState = true )
{
	global $seraph_accel_g_aGetExtContentsFailedSrvs;
	global $seraph_accel_g_getExtContentsNetTransport;

	$extCacheId = null;
	if( $ctxProcess !== null )
	{
		$extCacheId = md5( $url, true );
		list( $file, $cont ) = $ctxProcess[ 'cbs' ] -> ExtContents_CacheGet( $extCacheId );

		if( is_string( $cont ) && Gen::GetFileExt( $file ) == 'gz' && is_string( $cont = @gzdecode( $cont ) ) )
			$file = Gen::GetFileName( $file, true, true );

		if( is_string( $cont ) )
		{
			$contMimeType = Fs::GetMimeContentType( $file );
			return( $cont );
		}

		unset( $file, $cont );
	}

	$args = array( 'sslverify' => false, 'timeout' => $timeout, 'headers' => array() );
	if( $userAgentCmn )
		$args[ 'headers' ][ 'User-Agent' ] = 'Mozilla/99999.9 AppleWebKit/9999999.99 (KHTML, like Gecko) Chrome/999999.0.9999.99 Safari/9999999.99 Seraph-Accel-Agent/2.33.1';

	if( $serverId = Net::UrlParse( $url ) )
	{
		$args[ 'headers' ][ 'Host' ] = ($serverId[ 'host' ]??null);
		$serverId = Net::UrlDeParse( $serverId, 0, array( PHP_URL_USER, PHP_URL_PASS, PHP_URL_PATH, PHP_URL_QUERY, PHP_URL_FRAGMENT ) );
	}

	$args[ 'headers' ][ 'Accept' ] = '*/*';

	if( $rememberServerState && $serverId && Gen::HrFail( ($seraph_accel_g_aGetExtContentsFailedSrvs[ $serverId ]??null) ) )
		return( false );

	if( $seraph_accel_g_getExtContentsNetTransport === null )
	{
		$seraph_accel_g_getExtContentsNetTransport = Wp::GetRemoteTransport();
		if( !$seraph_accel_g_getExtContentsNetTransport )
			$seraph_accel_g_getExtContentsNetTransport = false;
	}

	if( $seraph_accel_g_getExtContentsNetTransport )
	{
		$args[ 'transport' ] = $seraph_accel_g_getExtContentsNetTransport;

		$args[ 'headers' ][ 'Connection' ] = 'keep-alive';
		$args[ 'headers' ][ 'Keep-Alive' ] = 'timeout=570, max=1000';
	}

	if( isset( $ctxProcess[ '_stat' ] ) )
		$ctxProcess[ '_stat' ][ 'netExtCount' ][ 'v' ] += 1;

	$res = Wp::RemoteGet( $url, $args );
	$hr = Net::GetHrFromWpRemoteGet( $res );
	if( Gen::HrFail( $hr ) )
	{

		if( $rememberServerState && ( $hr == Gen::E_TIMEOUT || $hr == Net::E_TIMEOUT ) && $serverId )
			$seraph_accel_g_aGetExtContentsFailedSrvs[ $serverId ] = $hr;
		return( false );
	}

	$contMimeType = ( string )Net::GetHeaderFromWpRemoteRequestRes( $res, 'content-type' );
	$cont = wp_remote_retrieve_body( $res );

	if( isset( $ctxProcess[ '_stat' ] ) )
		$ctxProcess[ '_stat' ][ 'netExtSz' ][ 'v' ] += strlen( $cont );

	if( ( $nPos = strpos( $contMimeType, ';' ) ) !== false )
		$contMimeType = substr( $contMimeType, 0, $nPos );
	$contMimeType = trim( $contMimeType );

	if( $extCacheId !== null )
	{

		$contCacheTtl = Gen::ParseProps( ( string )Net::GetHeaderFromWpRemoteRequestRes( $res, 'cache-control' ), ',' );
		if( isset( $contCacheTtl[ 'no-cache' ] ) || isset( $contCacheTtl[ 'no-store' ] ) )
			$contCacheTtl = 5 * 60;
		else if( isset( $contCacheTtl[ 's-maxage' ] ) )
			$contCacheTtl = ( int )$contCacheTtl[ 's-maxage' ] - ( int )Net::GetHeaderFromWpRemoteRequestRes( $res, 'age' );
		else if( isset( $contCacheTtl[ 'max-age' ] ) )
			$contCacheTtl = ( int )$contCacheTtl[ 'max-age' ] - ( int )Net::GetHeaderFromWpRemoteRequestRes( $res, 'age' );
		else
		{
			if( $contCacheTtl = ( string )Net::GetHeaderFromWpRemoteRequestRes( $res, 'expires' ) )
			{
				if( $sDate = ( string )Net::GetHeaderFromWpRemoteRequestRes( $res, 'date' ) )
					$contCacheTtl = Net::GetTimeFromHdrVal( $contCacheTtl ) - Net::GetTimeFromHdrVal( $sDate );
				else
					$contCacheTtl = Net::GetTimeFromHdrVal( $contCacheTtl ) - time();
			}
			else
				$contCacheTtl = 60 * 60 * 24;
		}

		if( $contCacheTtl > 0 && ( $fileType = Fs::GetFileTypeFromMimeContentType( $contMimeType ) ) )
		{
			$contCache = $cont;
			if( in_array( $fileType, array( 'css', 'js', 'html', 'txt' ) ) && function_exists( 'gzencode' ) )
			{
				$contCache = @gzencode( $contCache, 9 );
				if( $contCache === false )
					$contCache = $cont;
				else
					$fileType .= '.gz';
			}

			$ctxProcess[ 'cbs' ] -> ExtContents_CacheSet( $extCacheId, $fileType, $contCacheTtl, md5( $cont, true ), $contCache );
			unset( $contCache );
		}
	}

	return( $cont );
}

function CacheExtractPreparePageParams( &$args )
{
	$prms = ($args[ 'seraph_accel_prep' ]??null);
	if( !$prms )
		return( null );

	Net::CurRequestRemoveArgs( $args, array( 'seraph_accel_prep' ) );

	$prms = @json_decode( @base64_decode( Gen::SanitizeTextData( $prms ) ), true );
	if( hash_hmac( 'md5', '' . ($prms[ '_tm' ]??null), GetSalt() ) !== ($prms[ 'nonce' ]??null) )
		return( false );

	unset( $prms[ '_tm' ] );
	unset( $prms[ 'nonce' ] );

	if( isset( $prms[ 'pc' ] ) )
		$prms[ 'pc' ] = ProcessCtlData_GetFullPath( $prms[ 'pc' ] );

	if( isset( $_SERVER[ 'HTTP_X_SERAPH_ACCEL_GEO_REMOTE_ADDR' ] ) )
		$_SERVER[ 'REMOTE_ADDR' ] = $_SERVER[ 'HTTP_X_REAL_IP' ] = $_SERVER[ 'HTTP_X_FORWARDED_FOR' ] = $_SERVER[ 'HTTP_X_SERAPH_ACCEL_GEO_REMOTE_ADDR' ];

	return( $prms );
}

function GetCacheViewDeviceGrp( $settCache, $userAgent )
{
	if( !($settCache[ 'views' ]??null) )
		return( null );

	$viewsDeviceGrps = Gen::GetArrField( $settCache, array( 'viewsDeviceGrps' ), array() );

	foreach( $viewsDeviceGrps as $viewsDeviceGrp )
	{
		if( !($viewsDeviceGrp[ 'enable' ]??null) )
			continue;

		$a = implode( ' ', Gen::GetArrField( $viewsDeviceGrp, array( 'agents' ), array() ) );
		if( $a && stripos( $userAgent, $a ) !== false )
			return( $viewsDeviceGrp );
	}

	foreach( $viewsDeviceGrps as $viewsDeviceGrp )
	{
		if( !($viewsDeviceGrp[ 'enable' ]??null) )
			continue;

		if( MatchUserAgentExpressions( $userAgent, Gen::GetArrField( $viewsDeviceGrp, array( 'agents' ), array() ) ) )
			return( $viewsDeviceGrp );
	}

	return( null );
}

function InitTimeoutClnForWpNonce( $settCache )
{
	static $g_bInited;

	if( $g_bInited )
		return;

	$useTimeoutClnForWpNonce = Gen::GetArrField( $settCache, array( 'useTimeoutClnForWpNonce' ), 0 );
	if( !Gen::GetArrField( $settCache, array( 'enable' ), false ) || !$useTimeoutClnForWpNonce )
	{
		$g_bInited = true;
		return;
	}

	$ctx = new AnyObj();

	if( $useTimeoutClnForWpNonce === 2 )
	{
		$ctx -> nonceTtlNeeded = 0;
		if( !Gen::GetArrField( $settCache, array( 'lazyInv' ), false ) )
			$ctx -> nonceTtlNeeded = Gen::GetArrField( $settCache, array( 'timeout' ), 0 ) * 60;

		$nonceTtlNeededCln = Gen::GetArrField( $settCache, array( 'timeoutCln' ), 0 ) * 60;
		if( !$ctx -> nonceTtlNeeded || $nonceTtlNeededCln < $ctx -> nonceTtlNeeded )
			$ctx -> nonceTtlNeeded = $nonceTtlNeededCln;

		if( !$ctx -> nonceTtlNeeded )
			$ctx -> nonceTtlNeeded = PHP_INT_MAX;

		if( Gen::GetArrField( $settCache, array( 'ctx' ), false ) && !Gen::GetArrField( $settCache, array( 'ctxSkip' ), false ) )
		{
			$ctx -> nonceTtlNeededLoggedin = Gen::GetArrField( $settCache, array( 'ctxTimeoutCln' ), 0 ) * 60;
			if( !$ctx -> nonceTtlNeededLoggedin )
				$ctx -> nonceTtlNeededLoggedin = PHP_INT_MAX;
		}
		else
			$ctx -> nonceTtlNeededLoggedin = 0;
	}
	else
	{
		$ctx -> nonceTtlNeeded = Gen::GetArrField( $settCache, array( 'timeoutCln' ), 0 ) * 60 * 2;
		$ctx -> nonceTtlNeededLoggedin = ( Gen::GetArrField( $settCache, array( 'ctx' ), false ) && !Gen::GetArrField( $settCache, array( 'ctxSkip' ), false ) ) ? ( Gen::GetArrField( $settCache, array( 'ctxTimeoutCln' ), 0 ) * 60 * 2 ) : 0;
	}

	{
		$ctx -> cb =
			function( $ctx, $nonceTtl )
			{
				$nonceTtlNeeded = is_user_logged_in() ? $ctx -> nonceTtlNeededLoggedin : $ctx -> nonceTtlNeeded;
				return( $nonceTtl < $nonceTtlNeeded ? $nonceTtlNeeded : $nonceTtl );
			};

		add_filter( 'nonce_life', array( $ctx, 'cb' ), 99999 );
	}

	{
		$ctx -> cbWpForms =
			function( $ctx, $times )
			{
				$nonceTtlNeeded = is_user_logged_in() ? $ctx -> nonceTtlNeededLoggedin : $ctx -> nonceTtlNeeded;
				if( !$nonceTtlNeeded )
				    return( $times );

				$nTtlDays = ( int )( $nonceTtlNeeded / DAY_IN_SECONDS );
				for( $day = 1; $day <= $nTtlDays; $day++ )
					$times[] = $day * DAY_IN_SECONDS;
				return( $times );
			};

		add_filter( 'wpforms_form_token_check_before_today', array( $ctx, 'cbWpForms' ), 99999 );
	}

	$g_bInited = true;
}

function GetCurHdrsToStoreInCache( $settCache )
{
	$res = array();

	$hdrPatterns = ($settCache[ 'hdrs' ]??null);
	if( !$hdrPatterns )
		return( $res );

	foreach( $hdrPatterns as $i => $hdrPattern )
	{
		if( !Gen::StrStartsWith( $hdrPattern, 'set:' ) )
			continue;

		$res[] = substr( $hdrPattern, 4 );
		unset( $hdrPatterns[ $i ] );
	}

	foreach( headers_list() as $hdr )
	{
		foreach( $hdrPatterns as $hdrPattern )
		{
			if( @preg_match( $hdrPattern, $hdr ) )
			{
				$res[] = $hdr;
				break;
			}
		}
	}

	return( $res );
}

function VirtUriPath2Real( $path, array $aVPth )
{
	foreach( $aVPth as $vPth )
	{
		$n = 0;
		$path = @preg_replace( $vPth[ 'f' ], $vPth[ 'r' ], $path, -1, $n );
		if( $n )
			break;
	}

	return( $path );
}

function GetVirtUriPathsFromSett( $sett )
{
	return( Gen::GetArrField( Gen::UnserializeEx( ( string )base64_decode( Gen::GetArrField( $sett, array( 'cache', '_vPth' ), '' ) ) ), array( '' ), array() ) );
}

function _SetExpirableOption( $option, $value, $timeout )
{
	update_option( $option, $value, false );
	update_option( $option . '_tmMax', time() + $timeout, false );
}

function _DelExpirableOption( $option )
{
	delete_option( $option );
	delete_option( $option . '_tmMax' );
}

function _DelExpiredOption( $option )
{
	$tmMax = get_option( $option . '_tmMax' );
	if( $tmMax && $tmMax < time() )
		_DelExpirableOption( $option );
}

function GetCountryCodeByIp( $settCache, &$ip_address )
{

	$country_code = '^';

	return( $country_code );
}

function GetRegion2IPMap()
{
	$lock = new Lock( GetCacheDir() . '/db/l', false );

	if( $lock -> Acquire( 5 ) )
	{
		$data = ( string )Gen::FileGetContents( GetCacheDir() . '/db/mm/c2ip-v1.dat' );
		$lock -> Release();
	}
	else
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 5 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
	unset( $lock );

	$aRegionsIp = Gen::UnserializeEx( $data );
	return( is_array( $aRegionsIp ) ? $aRegionsIp : array() );
}

function DoesViewGeoGrpItemMatchEx( $aa, $countryCode )
{
	$matched = false;
	foreach( $aa as $a )
	{
		$v = null;
		if( IsStrRegExp( $a[ 'expr' ] ) )
		{
			if( @preg_match( $a[ 'expr' ], $countryCode ) )
				$v = $countryCode;
		}
		else if( $countryCode === $a[ 'expr' ] )
			$v = $countryCode;

		$matched = ExprConditionsSet_ItemOp( $a, $v );
		if( !$matched )
			break;
	}

	return( $matched );
}

function GetViewGeoId( $settCache, $serverArgs, &$ip, $geoIdForce = null )
{
	$aRegionsIp = GetRegion2IPMap();

	$aGrp = Gen::GetArrField( $settCache, array( 'viewsGeo', 'grps' ), array() );

	if( $geoIdForce !== null && $aRegionsIp )
	{
		$countryCodeForce = null;
		if( $geoIdForce === '' || Gen::StrStartsWith( $geoIdForce, 'G^' ) )
		{
			foreach( $aGrp as $grpId => $grp )
			{
				if( !($grp[ 'enable' ]??null) || ( $geoIdForce !== '' && $geoIdForce !== $grpId ) )
					continue;

				$grpItem = Gen::ArrGetByPos( Gen::GetArrField( $grp, array( 'items' ), array() ), 0 );
				if( ExprConditionsSet_IsTrivial( ExprConditionsSet_Parse( $grpItem ) ) )
				{
					if( isset( $aRegionsIp[ $grpItem ] ) )
						$countryCodeForce = $grpItem;
				}

				break;
			}
		}
		else
			$countryCodeForce = $geoIdForce;

		if( $countryCodeForce && isset( $aRegionsIp[ $countryCodeForce ] ) )
		{
			$ip = $aRegionsIp[ $countryCodeForce ];
			return( $geoIdForce );
		}
	}

	$countryCode = isset( $serverArgs[ 'HTTP_CF_IPCOUNTRY' ] ) ? trim( $serverArgs[ 'HTTP_CF_IPCOUNTRY' ] ) : '';
	if( !$countryCode )
		$countryCode = GetCountryCodeByIp( $settCache, $ip );

	$viewGeoId = null;
	$grpIsFirst = true;
	$countryCodeForce = null;
	foreach( $aGrp as $grpId => $grp )
	{
		if( !($grp[ 'enable' ]??null) )
			continue;

		$matched = false;
		$countryCodeFirstTmp = null;
		foreach( Gen::GetArrField( $grp, array( 'items' ), array() ) as $grpItem )
		{
			$aa = ExprConditionsSet_Parse( $grpItem );
			if( $countryCodeFirstTmp === null && ExprConditionsSet_IsTrivial( $aa ) )
				$countryCodeFirstTmp = $grpItem;

			if( !DoesViewGeoGrpItemMatchEx( $aa, $countryCode ) )
				continue;

			$matched = true;
			break;
		}

		if( $matched )
		{
			$viewGeoId = $grpIsFirst ? '' : $grpId;
			$countryCodeForce = $countryCodeFirstTmp;
			break;
		}

		$grpIsFirst = false;
	}

	if( $aRegionsIp )
	{
		if( $countryCodeForce && isset( $aRegionsIp[ $countryCodeForce ] ) )
			$ip = $aRegionsIp[ $countryCodeForce ];
		else if( $countryCode != '^' && isset( $aRegionsIp[ $countryCode ] ) )
			$ip = $aRegionsIp[ $countryCode ];
		else
			$ip = '127.0.0.1';
	}

	if( $viewGeoId === null )
		$viewGeoId = $countryCode;

	return( $viewGeoId );
}

function DepsExpand( $a, $bExpand = true )
{
	$aRes = array();
	foreach( $a as $type => $aId )
		$aRes[ $type ] = $bExpand ? array_fill_keys( $aId, array() ) : array_keys( $aId );
	return( $aRes );
}

function DepsDiff( $a, $aNew )
{
	$aRes = array_diff_key( $aNew, $a );
	foreach( $a as $type => $aoiCi )
		$aRes[ $type ] = array_diff_key( Gen::GetArrField( $aNew, array( $type ), array() ), $aoiCi );
	return( $aRes );
}

function DepsAdd( &$a, $type, $oiCi )
{
	$a[ $type ][ $oiCi ] = array();
}

function DepsAddMany( &$a, $aDeps )
{
	foreach( $aDeps as $type => $aoiCi )
		foreach( $aoiCi as $oiCi => $v )
			DepsAdd( $a, $type, $oiCi );
}

function DepsRemove( &$a, $aRem )
{
	foreach( $aRem as $type => $aoiCi )
	{
		foreach( $aoiCi as $oiCi => $v )
			unset( $a[ $type ][ $oiCi ] );

		if( isset( $a[ $type ] ) && !count( $a[ $type ] ) )
			unset( $a[ $type ] );
	}
}

class DscLockUpdater
{
	private $timeout;

	private $lock;
	private $tmLastUpdate = 0.0;

	function __construct( $timeout = 0.0 )
	{
		$this -> timeout = $timeout;
		$this -> lock = new Lock( 'dl', GetCacheDir() );
	}

	function __destruct()
	{
		$this -> Release( true );
	}

	function Acquire()
	{
		$res = $this -> lock -> Acquire( 2 );
		if( $res === false )
			LogWrite( 'Can\'t lock \'' . $this -> lock -> GetFileName() . '\' file within 2 seconds', Ui::MsgWarn, 'Generic' );
		return( $res !== false );
	}

	function Release( $force = false )
	{
		if( $this -> timeout && !$force )
		{
			$tmCur = microtime( true );
			if( $tmCur - $this -> tmLastUpdate < $this -> timeout )
				return;

			$this -> tmLastUpdate = $tmCur;
		}

		$this -> lock -> Release();
	}
}

function CacheExt_Clear_CopyHdrs( &$aSrv )
{
	if( isset( $aSrv[ 'cw_allowed_ip' ] ) )
		$aSrv[ 'HTTP_X_SERAPH_ACCEL_CW_ALLOWED_IP' ] = $aSrv[ 'cw_allowed_ip' ];
	if( isset( $aSrv[ 'PRESSABLE_PROXIED_REQUEST' ] ) )
		$aSrv[ 'HTTP_X_SERAPH_ACCEL_PRESSABLE_PROXIED_REQUEST' ] = $aSrv[ 'PRESSABLE_PROXIED_REQUEST' ];
	if( isset( $aSrv[ 'WARPDRIVE_API' ] ) )
		$aSrv[ 'HTTP_X_SERAPH_ACCEL_WARPDRIVE_API' ] = $aSrv[ 'WARPDRIVE_API' ];
	if( isset( $aSrv[ 'H_PLATFORM' ] ) )
		$aSrv[ 'HTTP_X_SERAPH_ACCEL_H_PLATFORM' ] = $aSrv[ 'H_PLATFORM' ];
}

function CacheExt_Clear_CopyHdrsArr()
{
	return( array( 'HTTP_X_LSCACHE', 'HTTP_X_ZXCS_VHOST', 'HTTP_X_SERAPH_ACCEL_CW_ALLOWED_IP', 'HTTP_X_SERAPH_ACCEL_PRESSABLE_PROXIED_REQUEST', 'HTTP_X_SERAPH_ACCEL_WARPDRIVE_API', 'HTTP_X_VARNISH', 'HTTP_X_SERAPH_ACCEL_H_PLATFORM' ) );
}

function CacheAdditional_WarmupUrl( $settCache, $url, $aHdrs, $cbIsAborted = null )
{

	$asyncMode = null;

	if( $asyncMode == 'ec' )
		return;

	$srvUpdTimeout = Gen::GetArrField( $settCache, array( 'srvUpdTimeout' ), 5 );
	foreach( $aHdrs as $hdrsId => $headers )
	{
		if( !isset( $headers[ 'User-Agent' ] ) )
			$headers[ 'User-Agent' ] = ($headers[ 'X-Seraph-Accel-Postpone-User-Agent' ]??'Mozilla/99999.9 AppleWebKit/9999999.99 (KHTML, like Gecko) Chrome/999999.0.9999.99 Safari/9999999.99 Seraph-Accel-Agent/2.33.1');
		$headers[ 'User-Agent' ] = str_ireplace( 'Seraph-Accel-Agent/', 'Seraph-Accel-Agent-WarmUp/', $headers[ 'User-Agent' ] );
		unset( $headers[ 'X-Seraph-Accel-Postpone-User-Agent' ] );

		if( isset( $headers[ 'X-Seraph-Accel-Geo-Remote-Addr' ] ) )
			$headers[ 'X-Real-Ip' ] = $headers[ 'X-Forwarded-For' ] = $headers[ 'X-Seraph-Accel-Geo-Remote-Addr' ];

		$bProcess = true;
		$tmStart = microtime( true );
		for( ;; )
		{
			$requestRes = Wp::RemoteGet( $url, array( 'timeout' => $srvUpdTimeout, 'headers' => $headers, 'sslverify' => false,  ) );
			if( Net::GetHrFromWpRemoteGet( $requestRes ) !== Gen::S_OK )
			{
				$bProcess = false;
				break;
			}

			$cacheStatusCf = Net::GetHeaderFromWpRemoteRequestRes( $requestRes, 'cf-cache-status' );

			if( $cacheStatusCf != 'MISS' && $cacheStatusCf != 'EXPIRED' )
				break;

			if( ( microtime( true ) - $tmStart > $srvUpdTimeout ) || ( $cbIsAborted && call_user_func( $cbIsAborted ) ) )
			{
				$bProcess = false;
				break;
			}

			sleep( 1 );
		}

		if( !$bProcess )
			break;
	}
}

function CacheAdditional_UpdateCurUrl( $settCache, $srvUpd = false, $urlCur = null )
{
	global $seraph_accel_g_simpCacheMode;

	if( $seraph_accel_g_simpCacheMode !== null )

		return;

	if( IsBatCacheRtm() )
	{
		if( $urlCur === null )
		    $urlCur = GetCurRequestUrl();
		BatCache_Clear( $urlCur );
	}

	if( Gen::GetArrField( $settCache, array( 'srvClr' ), false ) && function_exists( 'seraph_accel\\CacheExt_Clear' ) )
	{
		if( $urlCur === null )
			$urlCur = GetCurRequestUrl();
		CacheExt_Clear( $urlCur );
	}

	if( $srvUpd && Gen::GetArrField( $settCache, array( 'srvUpd' ), false ) )
	{
		if( $urlCur === null )
			$urlCur = GetCurRequestUrl();

		global $seraph_accel_g_ctxCache;

		$aHdrs = array( $seraph_accel_g_ctxCache !== null ? $seraph_accel_g_ctxCache -> viewId : 'cur' => Net::GetRequestHeaders() );
		CacheAdditional_WarmupUrl( $settCache, $urlCur, $aHdrs );
	}
}

function _Stat_GetStgPrms( $dir, $periodId )
{
	return( array( 'dirFilesPattern' => $dir . '/v1/' . $periodId . '_*.dat.gz' ) );
}

function StatAdd( $siteId, $aStatAdd )
{
	$aPeriod = array(); $tmClean;
	{
		$dt = new \DateTime();

		$aPeriod[ 'h' ] = Gen::AlignNLow( $dt -> getTimestamp(), (60 * 60) );
		$aPeriod[ 'd' ] = Gen::AlignNLow( $dt -> getTimestamp(), ((60 * 60) * 24) );

		list( $nCurYear, $nCurMonth ) = array_values( DateTime::GetFmtVals( $dt, 1, array( DateTime::FMT_YEAR, DateTime::FMT_MONTH ) ) );

		$dt -> setTime( 0, 0 );
		$dt -> setDate( $nCurYear, $nCurMonth, 1 );
		$aPeriod[ 'm' ] = $dt -> getTimestamp();

		$dt -> add( DateInterval::FromMonths( -1 ) );
		$tmClean = $dt -> getTimestamp();

		unset( $dt );
	}

	$dir = GetCacheDir() . '/s/' . $siteId . '/st/p';
	$lock = new Lock( 'l', $dir );

	if( !$lock -> Acquire( 3 ) )
	{
		LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 3 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
		return( Gen::E_FAIL );
	}

	$hr = Gen::S_OK;

	foreach( $aPeriod as $periodId => $tmGranularity )
	{
		$a = new ArrayOnFiles( _Stat_GetStgPrms( $dir, $periodId ) );

		foreach( $a as $tm => $aStat )
			if( $tm < $tmClean )
				unset( $a[ $tm ] );

		$aStat = ($a[ $tmGranularity ]??array());
		Gen::ArrPlus( $aStat, $aStatAdd );
		if( $a -> setItem( $tmGranularity, $aStat ) === false )
			$hr = Gen::E_FAIL;

		$a -> dispose();
	}

	$lock -> Release();
	return( $hr );
}

function Stat_IsProcQuotaReached( $settGlobal )
{
	$aQuotaGlobal = Gen::GetArrField( $settGlobal, array( 'contPr', 'quotaGlob' ), array() );

	$sum = 0;
	array_walk_recursive( $aQuotaGlobal,
		function( $v ) use( &$sum )
		{
			if( is_numeric( $v ) )
				$sum += $v;
		}
	);

	if( !$sum )
		return( false );

	$aPeriod = array();
	{
		$dt = new \DateTime();
		$aPeriod[ 'h' ] = Gen::AlignNLow( $dt -> getTimestamp(), (60 * 60) );
		$aPeriod[ 'd' ] = Gen::AlignNLow( $dt -> getTimestamp(), ((60 * 60) * 24) );

		list( $nCurYear, $nCurMonth ) = array_values( DateTime::GetFmtVals( $dt, 1, array( DateTime::FMT_YEAR, DateTime::FMT_MONTH ) ) );

		$dt -> setTime( 0, 0 );
		$dt -> setDate( $nCurYear, $nCurMonth, 1 );
		$aPeriod[ 'm' ] = $dt -> getTimestamp();

		foreach( $aPeriod as $periodId => $tmGranularity )
			$aPeriod[ $periodId ] = array( 'tmGranularity' => $tmGranularity, 'stat' => array( 'c' => 0.0 ) );

		unset( $dt );
	}

	foreach( GetSiteIds() as $siteId )
	{
		$dir = GetCacheDir() . '/s/' . $siteId . '/st/p';
		$lock = new Lock( 'l', $dir );

		if( !$lock -> Acquire( 3 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 3 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			continue;
		}

		foreach( $aPeriod as $periodId => &$period )
		{
			$a = new ArrayOnFiles( _Stat_GetStgPrms( $dir, $periodId ) );
			Gen::ArrPlus( $period[ 'stat' ], ($a[ $period[ 'tmGranularity' ] ]??array()) );
			$a -> dispose();
			unset( $a );
		}
		unset( $period );

		$lock -> Release();
	}

	foreach( $aPeriod as $periodId => $period )
	{
		$cpuMax = ($aQuotaGlobal[ $periodId ][ 'c' ]??0);
		if( !$cpuMax )
			continue;

		if( ($period[ 'stat' ][ 'c' ]??0.0) > $cpuMax )
			return( true );
	}

	return( false );
}

function Stat_IsProcQuotaEnabled( $settGlobal )
{
	$aQuotaGlobal = Gen::GetArrField( $settGlobal, array( 'contPr', 'quotaGlob' ), array() );

	$sum = 0;
	array_walk_recursive( $aQuotaGlobal,
		function( $v ) use( &$sum )
		{
			if( is_numeric( $v ) )
				$sum += $v;
		}
	);

	return( !!$sum );
}

function Stat_Get( $siteId = null )
{
	$aPeriod = array();
	{
		$dt = new \DateTime();
		$aPeriod[ 'h' ] = Gen::AlignNLow( $dt -> getTimestamp(), (60 * 60) );
		$aPeriod[ 'd' ] = Gen::AlignNLow( $dt -> getTimestamp(), ((60 * 60) * 24) );

		list( $nCurYear, $nCurMonth ) = array_values( DateTime::GetFmtVals( $dt, 1, array( DateTime::FMT_YEAR, DateTime::FMT_MONTH ) ) );

		$dt -> setTime( 0, 0 );
		$dt -> setDate( $nCurYear, $nCurMonth, 1 );
		$aPeriod[ 'm' ] = $dt -> getTimestamp();

		foreach( $aPeriod as $periodId => $tmGranularity )
			$aPeriod[ $periodId ] = array( 'tmGranularity' => $tmGranularity, 'stat' => array( 'c' => 0.0 ) );

		unset( $dt );
	}

	foreach( ( $siteId ? array( $siteId ) : GetSiteIds() ) as $siteId )
	{
		$dir = GetCacheDir() . '/s/' . $siteId . '/st/p';
		$lock = new Lock( 'l', $dir );

		if( !$lock -> Acquire( 3 ) )
		{
			LogWrite( 'Can\'t lock \'' . $lock -> GetFileName() . '\' file within 3 seconds, acquired stack: ' . json_encode( $lock -> GetAcquiredStack() ), Ui::MsgWarn, 'Generic' );
			continue;
		}

		foreach( $aPeriod as $periodId => &$period )
		{
			$a = new ArrayOnFiles( _Stat_GetStgPrms( $dir, $periodId ) );
			Gen::ArrPlus( $period[ 'stat' ], ($a[ $period[ 'tmGranularity' ] ]??array()) );
			$a -> dispose();
			unset( $a );
		}
		unset( $period );

		$lock -> Release();
	}

	foreach( $aPeriod as $periodId => &$period )
		$period = $period[ 'stat' ];
	unset( $period );

	return( $aPeriod );
}

function IsBatCacheRtm()
{
	global $batcache;
	return( $batcache && is_object( $batcache ) );
}

function BatCache_Clear( $url = null )
{
	global $batcache;

	if( !$batcache )
		return( false );

	wp_cache_init();
	$batcache -> configure_groups();

	if( !isset( $batcache -> group ) )
		return( false );

	if( $url === null )
	{
		if( function_exists( 'wp_cache_flush_group' ) )
		{
			wp_cache_flush_group( $batcache -> group );
			if( isset( $batcache -> flush_group ) )
				wp_cache_flush_group( $batcache -> flush_group );
		}
		else
			wp_cache_flush();

		return( true );
	}

	$urlComps = Net::UrlParse( $url, Net::URLPARSE_F_QUERY );
	if( !$urlComps && !isset( $urlComps[ 'host' ] ) )
		return( false );

	if( isset( $batcache -> ignored_query_args ) )
		foreach( $batcache -> ignored_query_args as $arg )
			unset( $urlComps[ 'query' ][ $arg ] );
	ksort( $urlComps[ 'query' ] );

	$keysOld = $batcache -> keys;
	$batcache -> keys = array(
		'host' => Net::GetRequestHost( array( 'SERVER_NAME' => ($urlComps[ 'host' ]??''), 'SERVER_PORT' => ($urlComps[ 'port' ]??null) ) ),
		'method' => 'GET',
		'path' => ($urlComps[ 'path' ]??''),
		'query' => ($urlComps[ 'query' ]??array()),
		'extra' => array(),
	);

	$batcache -> add_flush_keys();

	$keys = $batcache -> keys;
	$batcache -> keys = $keysOld;

	if( isset( $batcache -> origin ) )
		$keys[ 'origin' ] = $batcache -> origin;

	if( ($urlComps[ 'scheme' ]??'') == 'https' )
		$keys[ 'ssl' ] = true;

	foreach( array( null, array( 'mobile-force', 'true' ), array( 'mobile-force', 'false' ) ) as $kv1 )
	{
		if( $kv1 )
			$keys[ 'extra' ][ $kv1[ 0 ] ] = $kv1[ 1 ];

		foreach( array( null, array( 'mobile', 'blackberry' ), array( 'mobile', 'windows-phone7' ), array( 'mobile', 'dumb' ), array( 'mobile', 'iphone' ), array( 'mobile', 'smart' ) ) as $kv2 )
		{
			if( $kv2 )
				$keys[ 'extra' ][ $kv2[ 0 ] ] = $kv2[ 1 ];

			foreach( array( null, array( 'ipad', 'ipad-safari' ), array( 'ipad', 'ipad' ), array( 'tablet', 'tablet' ) ) as $kv3 )
			{
				if( $kv3 )
					$keys[ 'extra' ][ $kv3[ 0 ] ] = $kv3[ 1 ];

				wp_cache_delete( md5( Gen::Serialize( $keys ) ), $batcache -> group );

				if( $kv3 )
					unset( $keys[ 'extra' ][ $kv3[ 0 ] ] );
			}

			if( $kv2 )
				unset( $keys[ 'extra' ][ $kv2[ 0 ] ] );
		}

		if( $kv1 )
			unset( $keys[ 'extra' ][ $kv1[ 0 ] ] );
	}

	return( true );
}

function BatCache_DontProcessCurRequest( $bForce = false )
{

	global $batcache;

	if( !$batcache )
		return( false );

	if( function_exists( 'batcache_cancel' ) )
		\batcache_cancel();

	if( $bForce )
		wp_cache_delete( $batcache -> url_key . '_genlock', $batcache -> group );

}

function LogGetRelativeFile( $idPrev = '' )
{
	static $g_fileRel;

	if( $g_fileRel === null )
		$g_fileRel = '/logs/log.' . Gen::GetNonce( 'logFileSfx', GetSalt() ) . ( $idPrev ? ( '.' . $idPrev ) : '' ) . '.txt';

	return( $g_fileRel );
}

function LogWrite( $text, $severity = Ui::MsgInfo, $category = 'DEBUG' )
{
	$file = GetCacheDir() . LogGetRelativeFile();

	Gen::LogWrite( $file, $text, $severity, $category );
}

