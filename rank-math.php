<?php
/**
 * Rank Math integrations for the Athletik child theme.
 *
 * Loading: this file is NOT required by functions.php. The Rank Math plugin
 * auto-loads `<active-theme>/rank-math.php` itself (see
 * seo-by-rank-math/rank-math.php ::includes()), so these filters are only
 * registered while the Rank Math plugin is active.
 *
 * @package MyAthletik
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the canonical homepage SEO title.
 *
 * @return string
 */
function myathletik_rank_math_home_title() {
	return myathletik_home_seo_title();
}

/**
 * Keep the homepage social title aligned with the document title.
 *
 * @param string $title Rank Math's generated social title.
 * @return string
 */
function myathletik_rank_math_home_social_title( $title ) {
	if ( is_front_page() ) {
		return myathletik_rank_math_home_title();
	}

	return $title;
}
add_filter( 'rank_math/frontend/title', 'myathletik_rank_math_home_social_title', 20 );
add_filter( 'rank_math/opengraph/facebook/og_title', 'myathletik_rank_math_home_social_title', 20 );
add_filter( 'rank_math/opengraph/twitter/twitter_title', 'myathletik_rank_math_home_social_title', 20 );

/**
 * Keep the homepage social description aligned with the canonical meta.
 *
 * @param string $description Rank Math's generated social description.
 * @return string
 */
function myathletik_rank_math_home_social_description( $description ) {
	if ( is_front_page() ) {
		return myathletik_home_seo_description();
	}

	return $description;
}
add_filter( 'rank_math/opengraph/facebook/og_description', 'myathletik_rank_math_home_social_description', 19 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'myathletik_rank_math_home_social_description', 19 );

/**
 * Return the current technical article record when applicable.
 *
 * @return array|null
 */
function myathletik_rank_math_current_technical_article() {
	if ( ! is_page() ) {
		return null;
	}

	$slug = get_post_field( 'post_name', get_queried_object_id() );

	return $slug ? myathletik_get_technical_article_data( $slug ) : null;
}

/**
 * Return Technical Guides hub metadata when applicable.
 *
 * @return array|null
 */
function myathletik_rank_math_current_technical_guides_hub() {
	return is_page( 'technical-guides' ) ? myathletik_technical_guides_hub_data() : null;
}

/**
 * Keep the technical article title and social title deterministic.
 *
 * @param string $title Rank Math generated title.
 * @return string
 */
function myathletik_rank_math_technical_article_title( $title ) {
	$article = myathletik_rank_math_current_technical_article();
	$hub     = myathletik_rank_math_current_technical_guides_hub();

	if ( $article ) {
		return $article['seo_title'];
	}

	return $hub ? $hub['seo_title'] : $title;
}
add_filter( 'rank_math/frontend/title', 'myathletik_rank_math_technical_article_title', 20 );
add_filter( 'rank_math/opengraph/facebook/og_title', 'myathletik_rank_math_technical_article_title', 21 );
add_filter( 'rank_math/opengraph/twitter/twitter_title', 'myathletik_rank_math_technical_article_title', 21 );

/**
 * Keep the technical article description and social description aligned.
 *
 * @param string $description Rank Math generated description.
 * @return string
 */
function myathletik_rank_math_technical_article_description( $description ) {
	$article = myathletik_rank_math_current_technical_article();
	$hub     = myathletik_rank_math_current_technical_guides_hub();

	if ( $article ) {
		return $article['meta_description'];
	}

	return $hub ? $hub['meta_description'] : $description;
}
add_filter( 'rank_math/frontend/description', 'myathletik_rank_math_technical_article_description', 20 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'myathletik_rank_math_technical_article_description', 20 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'myathletik_rank_math_technical_article_description', 20 );

/**
 * Supply the real technical article text for Rank Math's time-to-read output.
 *
 * The guides are theme-rendered from data arrays and template parts, so
 * post_content is empty and the enhanced sharing tags would otherwise report
 * "Less than a minute". The text mirrors the visible page: metadata copy,
 * table of contents, FAQs, references and the rendered body sections.
 *
 * @param string $content Text Rank Math would count words from.
 * @return string
 */
function myathletik_rank_math_technical_article_time_to_read_content( $content ) {
	$article = myathletik_rank_math_current_technical_article();

	if ( ! $article ) {
		return $content;
	}

	$slug = get_post_field( 'post_name', get_queried_object_id() );

	$text = implode(
		' ',
		array(
			$article['title'],
			$article['summary'],
			$article['intro'],
			implode( ' ', $article['toc'] ),
			$article['cta_kicker'],
			$article['cta_title'],
			$article['cta_copy'],
		)
	);

	foreach ( $article['faq'] as $item ) {
		$text .= ' ' . $item['question'] . ' ' . $item['answer'];
	}

	foreach ( $article['references'] as $reference ) {
		$text .= ' ' . $reference['label'];
	}

	ob_start();
	get_template_part( 'template-parts/technical-article/content', $slug, array( 'article' => $article ) );
	$body = ob_get_clean();

	if ( is_string( $body ) ) {
		$text .= ' ' . wp_strip_all_tags( $body );
	}

	return trim( $text );
}
add_filter( 'rank_math/frontend/time_to_read_content', 'myathletik_rank_math_technical_article_time_to_read_content', 20 );

/**
 * Keep the Knitted Fabrics page description aligned with its evidence-reviewed
 * category record instead of the older Rank Math database value.
 *
 * @param string $description Rank Math generated description.
 * @return string
 */
function myathletik_rank_math_knitted_fabrics_description( $description ) {
	if ( ! is_page( 'knitted-fabrics-manufacturer' ) ) {
		return $description;
	}

	$category = myathletik_get_product_category_data( 'knitted-fabrics-manufacturer' );

	return ! empty( $category['meta_description'] ) ? $category['meta_description'] : $description;
}
add_filter( 'rank_math/frontend/description', 'myathletik_rank_math_knitted_fabrics_description', 22 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'myathletik_rank_math_knitted_fabrics_description', 22 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'myathletik_rank_math_knitted_fabrics_description', 22 );

/**
 * Read a code-first metadata field for categories managed in PHP and synced to Rank Math.
 *
 * @param string $field    Category key (`seo_title` or `meta_description`).
 * @param string $fallback Fallback value from Rank Math.
 * @return string
 */
function myathletik_rank_math_code_category_field( $field, $fallback ) {
	foreach ( array( 'sportswear-manufacturer', 'underwear-manufacturer', 'sports-accessories-manufacturer' ) as $slug ) {
		if ( ! is_page( $slug ) ) {
			continue;
		}
		$category = myathletik_get_product_category_data( $slug );
		return ! empty( $category[ $field ] ) ? $category[ $field ] : $fallback;
	}

	return $fallback;
}

/**
 * Keep code-first category titles and social titles aligned with category records.
 *
 * @param string $title Rank Math generated title.
 * @return string
 */
function myathletik_rank_math_category_title( $title ) {
	return myathletik_rank_math_code_category_field( 'seo_title', $title );
}
add_filter( 'rank_math/frontend/title', 'myathletik_rank_math_category_title', 22 );
add_filter( 'rank_math/opengraph/facebook/og_title', 'myathletik_rank_math_category_title', 22 );
add_filter( 'rank_math/opengraph/twitter/twitter_title', 'myathletik_rank_math_category_title', 22 );

/**
 * Keep code-first category descriptions and social descriptions aligned with category records.
 *
 * @param string $description Rank Math generated description.
 * @return string
 */
function myathletik_rank_math_category_description( $description ) {
	return myathletik_rank_math_code_category_field( 'meta_description', $description );
}
add_filter( 'rank_math/frontend/description', 'myathletik_rank_math_category_description', 22 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'myathletik_rank_math_category_description', 22 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'myathletik_rank_math_category_description', 22 );

/**
 * Use each approved technical content cover for Open Graph and Twitter cards.
 *
 * @param array $image Rank Math image data.
 * @return array
 */
function myathletik_rank_math_technical_content_social_image( $image ) {
	$content = myathletik_rank_math_current_technical_article();

	if ( ! $content ) {
		$content = myathletik_rank_math_current_technical_guides_hub();
	}

	if ( ! $content || empty( $content['featured_image'] ) ) {
		return $image;
	}

	return array(
		'url'    => myathletik_images_uri() . '/' . ltrim( $content['featured_image'], '/' ),
		'width'  => (int) $content['featured_width'],
		'height' => (int) $content['featured_height'],
		'alt'    => $content['featured_alt'],
		'type'   => 'image/webp',
	);
}
add_filter( 'rank_math/opengraph/facebook/image_array', 'myathletik_rank_math_technical_content_social_image', 20 );
add_filter( 'rank_math/opengraph/twitter/image_array', 'myathletik_rank_math_technical_content_social_image', 20 );

/**
 * Use each owner-approved product-category image for social cards.
 *
 * @param array $image Rank Math image data.
 * @return array
 */
function myathletik_rank_math_product_category_social_image( $image ) {
	$category = myathletik_get_current_product_category();

	if ( ! is_array( $category ) || empty( $category['social_image'] ) ) {
		return $image;
	}

	$image_url = esc_url_raw( myathletik_images_uri() . '/' . ltrim( $category['social_image'], '/' ) );

	return array(
		'url'    => $image_url,
		'width'  => (int) $category['social_image_width'],
		'height' => (int) $category['social_image_height'],
		'alt'    => $category['social_image_alt'],
		'type'   => $category['social_image_type'],
	);
}
add_filter( 'rank_math/opengraph/facebook/image_array', 'myathletik_rank_math_product_category_social_image', 21 );
add_filter( 'rank_math/opengraph/twitter/image_array', 'myathletik_rank_math_product_category_social_image', 21 );

/**
 * Keep the homepage WebPage entity aligned with canonical metadata.
 *
 * Organization and WebSite names intentionally remain the shorter brand name.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_home_schema_metadata( $data ) {
	if ( ! is_front_page() || ! is_array( $data ) || empty( $data['WebPage'] ) || ! is_array( $data['WebPage'] ) ) {
		return $data;
	}

	$data['WebPage']['name']        = myathletik_rank_math_home_title();
	$data['WebPage']['description'] = myathletik_home_seo_description();

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_home_schema_metadata', 100 );

/**
 * Return the appropriate WebPage type for the site's core pages.
 *
 * @return string Empty when the current request is outside the managed pages.
 */
function myathletik_rank_math_core_webpage_type() {
	if ( is_front_page() ) {
		return 'WebPage';
	}

	if (
		is_page(
			array(
				'sportswear-manufacturer',
				'underwear-manufacturer',
				'outdoor-clothing-manufacturer',
				'merino-wool-manufacturer',
				'silk-wear-manufacturer',
				'knitted-fabrics-manufacturer',
				'sports-accessories-manufacturer',
			)
		)
	) {
		return 'CollectionPage';
	}

	if ( is_page( 'about-us' ) ) {
		return 'AboutPage';
	}

	if ( is_page( 'contact' ) ) {
		return 'ContactPage';
	}

	if ( is_page( array( 'services', 'sustainability' ) ) ) {
		return 'WebPage';
	}

	if ( is_page( 'technical-guides' ) ) {
		return 'CollectionPage';
	}

	if ( myathletik_rank_math_current_technical_article() ) {
		return 'WebPage';
	}

	return '';
}

/**
 * Correct the page-level Schema for the site's core business pages.
 *
 * Rank Math's global Page default is Article, which adds an Article and its
 * WordPress author to every static page. These entities are intentionally
 * removed only from the managed business pages; normal Posts are unaffected.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_core_page_schema( $data ) {
	$webpage_type = myathletik_rank_math_core_webpage_type();

	if ( '' === $webpage_type || ! is_array( $data ) ) {
		return $data;
	}

	$remove_types = array( 'Article', 'BlogPosting', 'NewsArticle', 'Person' );

	foreach ( $data as $key => $entity ) {
		if ( ! is_array( $entity ) || empty( $entity['@type'] ) ) {
			continue;
		}

		if ( array_intersect( $remove_types, (array) $entity['@type'] ) ) {
			unset( $data[ $key ] );
		}
	}

	if ( ! empty( $data['WebPage'] ) && is_array( $data['WebPage'] ) ) {
		$data['WebPage']['@type'] = $webpage_type;
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_core_page_schema', 101 );

/**
 * Keep the Knitted Fabrics WebPage entity aligned with the visible, reviewed
 * metadata instead of the older Rank Math database description.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_knitted_fabrics_schema_description( $data ) {
	if (
		! is_page( 'knitted-fabrics-manufacturer' ) ||
		! is_array( $data ) ||
		empty( $data['WebPage'] ) ||
		! is_array( $data['WebPage'] )
	) {
		return $data;
	}

	$category = myathletik_get_product_category_data( 'knitted-fabrics-manufacturer' );

	if ( ! empty( $category['meta_description'] ) ) {
		$data['WebPage']['description'] = $category['meta_description'];
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_knitted_fabrics_schema_description', 105 );

/**
 * Keep code-first category WebPage entities aligned with category metadata.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_category_schema_metadata( $data ) {
	if ( ! is_array( $data ) || empty( $data['WebPage'] ) || ! is_array( $data['WebPage'] ) ) {
		return $data;
	}

	foreach ( array( 'sportswear-manufacturer', 'underwear-manufacturer', 'sports-accessories-manufacturer' ) as $slug ) {
		if ( ! is_page( $slug ) ) {
			continue;
		}
		$category = myathletik_get_product_category_data( $slug );
		if ( ! empty( $category['seo_title'] ) ) {
			$data['WebPage']['name'] = $category['seo_title'];
		}
		if ( ! empty( $category['meta_description'] ) ) {
			$data['WebPage']['description'] = $category['meta_description'];
		}
		break;
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_category_schema_metadata', 105 );

/**
 * Keep the publisher entity aligned with the public company details.
 *
 * Unverified opening hours are removed instead of publishing an assumption.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_publisher_schema( $data ) {
	if ( ! is_array( $data ) || empty( $data['publisher'] ) || ! is_array( $data['publisher'] ) ) {
		return $data;
	}

	if ( ! empty( $data['publisher']['logo'] ) && is_array( $data['publisher']['logo'] ) ) {
		foreach ( array( 'url', 'contentUrl' ) as $logo_url_key ) {
			if ( ! empty( $data['publisher']['logo'][ $logo_url_key ] ) ) {
				$data['publisher']['logo'][ $logo_url_key ] = set_url_scheme(
					$data['publisher']['logo'][ $logo_url_key ],
					'https'
				);
			}
		}
	}

	$data['publisher']['telephone'] = '+8613951139696';
	$data['publisher']['email']     = 'info@athletikapparel.com';
	// Keep the publisher as the public brand. Do not combine the U.S. entity's
	// legal name with the China production address in one Organization entity.
	unset( $data['publisher']['legalName'] );
	$data['publisher']['sameAs']    = array(
		'https://www.linkedin.com/company/111831319/',
		'https://www.instagram.com/athletikclothinginc/',
		'https://www.youtube.com/@athletikclothinginc',
	);
	$data['publisher']['address']   = array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => 'No.15, Zhongxing Road, Yangshe Town',
		'addressLocality' => 'Zhangjiagang',
		'addressRegion'   => 'Jiangsu',
		'postalCode'      => '215699',
		'addressCountry'  => 'CN',
	);

	unset( $data['publisher']['openingHours'] );

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_publisher_schema', 102 );

/**
 * Add Article and FAQPage entities that mirror the approved visible content.
 *
 * The public brand is used as an Organization author because no individual
 * author identity has been supplied. This avoids inventing a Person entity.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_technical_article_schema( $data ) {
	$article = myathletik_rank_math_current_technical_article();

	if ( ! $article || ! is_array( $data ) ) {
		return $data;
	}

	$page_id      = get_queried_object_id();
	$page_url     = get_permalink( $page_id );
	$article_id   = $page_url . '#article';
	$webpage_id   = ! empty( $data['WebPage']['@id'] ) ? $data['WebPage']['@id'] : $page_url . '#webpage';
	$publisher_id = ! empty( $data['publisher']['@id'] ) ? $data['publisher']['@id'] : home_url( '/#organization' );
	$image_id     = $page_url . '#primaryimage';
	$image_url    = myathletik_images_uri() . '/' . ltrim( $article['featured_image'], '/' );
	$modified_date = myathletik_technical_article_modified_date( $article, get_post_modified_time( DATE_W3C, false, $page_id ) );

	if ( ! empty( $article['updated_on'] ) && isset( $data['WebPage'] ) ) {
		$data['WebPage']['dateModified'] = $modified_date;
	}

	$data['technicalArticleImage'] = array(
		'@type'      => 'ImageObject',
		'@id'        => $image_id,
		'url'        => $image_url,
		'contentUrl' => $image_url,
		'width'      => (int) $article['featured_width'],
		'height'     => (int) $article['featured_height'],
		'caption'    => $article['featured_alt'],
	);

	$data['technicalArticle'] = array(
		'@type'            => 'Article',
		'@id'              => $article_id,
		'headline'         => $article['title'],
		'description'      => $article['meta_description'],
		'datePublished'    => get_post_time( DATE_W3C, false, $page_id ),
		'dateModified'     => $modified_date,
		'inLanguage'       => 'en-US',
		'articleSection'   => $article['article_section'],
		'mainEntityOfPage' => array( '@id' => $webpage_id ),
		'image'            => array( '@id' => $image_id ),
		'author'           => array(
			'@type' => 'Organization',
			'name'  => 'Athletik Clothing',
			'url'   => home_url( '/about-us/' ),
		),
		'publisher'        => array( '@id' => $publisher_id ),
		'about'            => $article['about'],
	);

	$questions = array();
	foreach ( $article['faq'] as $item ) {
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $item['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['answer'],
			),
		);
	}

	$data['technicalArticleFaq'] = array(
		'@type'      => 'FAQPage',
		'@id'        => $page_url . '#faq',
		'mainEntity' => $questions,
	);

	if ( ! empty( $article['item_list'] ) && is_array( $article['item_list'] ) ) {
		$list_id    = $page_url . '#manufacturer-shortlist';
		$list_items = array();

		foreach ( array_values( $article['item_list'] ) as $position => $item ) {
			if ( empty( $item['name'] ) || empty( $item['url'] ) ) {
				continue;
			}

			$list_items[] = array(
				'@type'    => 'ListItem',
				'position' => $position + 1,
				'item'     => array(
					'@type' => 'Organization',
					'name'  => $item['name'],
					'url'   => $item['url'],
				),
			);
		}

		if ( $list_items ) {
			$data['technicalArticleItemList'] = array(
				'@type'           => 'ItemList',
				'@id'             => $list_id,
				'name'            => $article['title'],
				'itemListOrder'   => 'https://schema.org/ItemListUnordered',
				'numberOfItems'   => count( $list_items ),
				'itemListElement' => $list_items,
			);
			$data['technicalArticle']['mainEntity'] = array( '@id' => $list_id );
		}
	}

	$data['technicalArticleBreadcrumb'] = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $page_url . '#breadcrumb',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => home_url( '/' ),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Technical Guides',
				'item'     => home_url( '/technical-guides/' ),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => $article['title'],
				'item'     => $page_url,
			),
		),
	);

	if ( ! empty( $data['WebPage'] ) && is_array( $data['WebPage'] ) ) {
		$data['WebPage']['name']        = $article['seo_title'];
		$data['WebPage']['description'] = $article['meta_description'];
		$data['WebPage']['mainEntity']  = array( '@id' => $article_id );
		$data['WebPage']['breadcrumb']  = array( '@id' => $page_url . '#breadcrumb' );
		$data['WebPage']['primaryImageOfPage'] = array( '@id' => $image_id );
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_technical_article_schema', 103 );

/**
 * Add the published-guide ItemList and visible breadcrumb trail to the hub.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_technical_guides_schema( $data ) {
	$hub = myathletik_rank_math_current_technical_guides_hub();

	if ( ! $hub || ! is_array( $data ) ) {
		return $data;
	}

	$page_url   = get_permalink( get_queried_object_id() );
	$itemlist   = $page_url . '#itemlist';
	$image_id   = $page_url . '#primaryimage';
	$image_url  = myathletik_images_uri() . '/' . ltrim( $hub['featured_image'], '/' );
	$list_items = array();
	$position   = 1;

	$data['technicalGuidesPrimaryImage'] = array(
		'@type'      => 'ImageObject',
		'@id'        => $image_id,
		'url'        => $image_url,
		'contentUrl' => $image_url,
		'width'      => (int) $hub['featured_width'],
		'height'     => (int) $hub['featured_height'],
		'caption'    => $hub['featured_alt'],
	);

	foreach ( myathletik_get_published_technical_articles() as $slug => $article ) {
		$list_items[] = array(
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => $article['title'],
			'url'      => home_url( '/' . $slug . '/' ),
		);
		++$position;
	}

	$data['technicalGuidesItemList'] = array(
		'@type'           => 'ItemList',
		'@id'             => $itemlist,
		'name'            => $hub['title'],
		'numberOfItems'   => count( $list_items ),
		'itemListElement' => $list_items,
	);

	$data['technicalGuidesBreadcrumb'] = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $page_url . '#breadcrumb',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => home_url( '/' ),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Technical Guides',
				'item'     => $page_url,
			),
		),
	);

	if ( ! empty( $data['WebPage'] ) && is_array( $data['WebPage'] ) ) {
		$data['WebPage']['name']        = $hub['seo_title'];
		$data['WebPage']['description'] = $hub['meta_description'];
		$data['WebPage']['mainEntity']  = array( '@id' => $itemlist );
		$data['WebPage']['breadcrumb']  = array( '@id' => $page_url . '#breadcrumb' );
		$data['WebPage']['primaryImageOfPage'] = array( '@id' => $image_id );
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_technical_guides_schema', 104 );

/**
 * Keep each product-category WebPage image aligned with its social-card image.
 *
 * @param array $data Rank Math JSON-LD entities.
 * @return array
 */
function myathletik_rank_math_product_category_schema_image( $data ) {
	$category = myathletik_get_current_product_category();

	if ( ! is_array( $category ) || empty( $category['social_image'] ) || ! is_array( $data ) ) {
		return $data;
	}

	$page_url  = get_permalink( get_queried_object_id() );
	$image_id  = $page_url . '#primaryimage';
	$image_url = esc_url_raw( myathletik_images_uri() . '/' . ltrim( $category['social_image'], '/' ) );

	$data['productCategoryPrimaryImage'] = array(
		'@type'      => 'ImageObject',
		'@id'        => $image_id,
		'url'        => $image_url,
		'contentUrl' => $image_url,
		'width'      => (int) $category['social_image_width'],
		'height'     => (int) $category['social_image_height'],
		'caption'    => $category['social_image_alt'],
	);

	if ( ! empty( $data['WebPage'] ) && is_array( $data['WebPage'] ) ) {
		$data['WebPage']['primaryImageOfPage'] = array( '@id' => $image_id );
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'myathletik_rank_math_product_category_schema_image', 105 );

/**
 * Return the last significant update for theme-rendered core pages.
 *
 * The no-argument value is the latest managed-page update and is used by the
 * page Sitemap index. Passing a URL keeps unchanged pages on the previous
 * site-wide baseline while reflecting meaningful managed-page updates.
 *
 * @param string $url Optional absolute page URL.
 * @return int Unix timestamp in UTC.
 */
function myathletik_rank_math_core_sitemap_baseline( $url = '' ) {
	$latest = strtotime( '2026-09-16 08:10:00 UTC' );

	if ( '' === $url ) {
		return $latest;
	}

	$path = wp_parse_url( $url, PHP_URL_PATH );
	$path = is_string( $path ) ? '/' . trim( $path, '/' ) : '';
	$path = '/' === $path ? $path : trailingslashit( $path );

	if ( '/flatlock-vs-activeseam-technical-knitwear/' === $path ) {
		return $latest;
	}

	if (
		in_array(
			$path,
			array(
				'/flatlock-vs-overlock-technical-knitwear/',
				'/technical-knitwear-tech-pack-guide/',
				'/evaluate-technical-knitwear-oem/',
			),
			true
		)
	) {
		return strtotime( '2026-08-17 07:26:00 UTC' );
	}

	if ( '/' === $path ) {
		return strtotime( '2026-09-14 02:50:00 UTC' );
	}

	if ( in_array( $path, array( '/about-us/', '/merino-wool-manufacturer/' ), true ) ) {
		return strtotime( '2026-09-14 02:50:00 UTC' );
	}

	if ( in_array( $path, array( '/technical-guides/', '/top-sportswear-manufacturers-china/', '/sportswear-manufacturer/' ), true ) ) {
		return $latest;
	}

	if (
		in_array(
			$path,
			array(
				'/sportswear-manufacturer/',
				'/underwear-manufacturer/',
				'/outdoor-clothing-manufacturer/',
				'/silk-wear-manufacturer/',
				'/knitted-fabrics-manufacturer/',
				'/sports-accessories-manufacturer/',
			),
			true
		)
	) {
		return strtotime( '2026-09-11 02:30:00 UTC' );
	}

	return strtotime( '2026-08-08 02:30:00 UTC' );
}

/**
 * Check whether a Sitemap URL belongs to a managed core page.
 *
 * @param string $url Absolute Sitemap URL.
 * @return bool
 */
function myathletik_rank_math_is_core_sitemap_url( $url ) {
	$path = wp_parse_url( $url, PHP_URL_PATH );

	if ( ! is_string( $path ) ) {
		return false;
	}

	$path = '/' . trim( $path, '/' );
	$path = '/' === $path ? $path : trailingslashit( $path );

	return in_array(
		$path,
		array(
			'/',
			'/technical-guides/',
			'/top-sportswear-manufacturers-china/',
			'/flatlock-vs-overlock-technical-knitwear/',
			'/flatlock-vs-activeseam-technical-knitwear/',
			'/flatlock-vs-coverstitch-technical-knitwear/',
			'/technical-knitwear-tech-pack-guide/',
			'/merino-wool-base-layer-gsm-guide/',
			'/evaluate-technical-knitwear-oem/',
			'/activewear-compression-manufacturing-guide/',
			'/performance-underwear-manufacturing-guide/',
			'/sportswear-manufacturer/',
			'/underwear-manufacturer/',
			'/outdoor-clothing-manufacturer/',
			'/merino-wool-manufacturer/',
			'/silk-wear-manufacturer/',
			'/knitted-fabrics-manufacturer/',
			'/sports-accessories-manufacturer/',
			'/services/',
			'/sustainability/',
			'/about-us/',
			'/contact/',
		),
		true
	);
}

/**
 * Keep core-page Sitemap lastmod values aligned with real rendered changes.
 *
 * Rank Math normally uses only the WordPress database modification time. The
 * site's page bodies are theme-rendered, so that value does not change when a
 * template or the shared structured data changes.
 *
 * @param string $output Rendered XML for one Sitemap URL.
 * @param array  $url    Sitemap URL data.
 * @return string
 */
function myathletik_rank_math_core_sitemap_lastmod( $output, $url ) {
	if (
		! is_string( $output ) ||
		! is_array( $url ) ||
		empty( $url['loc'] ) ||
		! myathletik_rank_math_is_core_sitemap_url( $url['loc'] )
	) {
		return $output;
	}

	$modified = ! empty( $url['mod'] ) ? strtotime( $url['mod'] ) : 0;
	$modified = max( (int) $modified, myathletik_rank_math_core_sitemap_baseline( $url['loc'] ) );
	$article  = myathletik_get_technical_article_data( trim( wp_parse_url( $url['loc'], PHP_URL_PATH ), '/' ) );
	$date     = myathletik_technical_article_modified_date( $article, gmdate( DATE_W3C, $modified ) );
	$lastmod  = '<lastmod>' . esc_html( $date ) . '</lastmod>';

	if ( false !== strpos( $output, '<lastmod>' ) ) {
		return (string) preg_replace( '#<lastmod>[^<]*</lastmod>#', $lastmod, $output, 1 );
	}

	return (string) preg_replace( '#(\s*</url>\s*)$#', "\n\t\t" . $lastmod . '$1', $output, 1 );
}
add_filter( 'rank_math/sitemap/url', 'myathletik_rank_math_core_sitemap_lastmod', 20, 2 );

/**
 * Keep the Page Sitemap index timestamp aligned with its core-page entries.
 *
 * @param array  $entry       Sitemap index entry.
 * @param string $object_type Entry object type.
 * @param string $sitemap     Sitemap provider name.
 * @return array
 */
function myathletik_rank_math_page_sitemap_index_lastmod( $entry, $object_type, $sitemap ) {
	if ( ! is_array( $entry ) || 'post' !== $object_type || 'page' !== $sitemap ) {
		return $entry;
	}

	$current          = ! empty( $entry['lastmod'] ) ? strtotime( $entry['lastmod'] ) : 0;
	// This is the Sitemap cache release time, not a page's content update time.
	$cache_release    = (int) strtotime( get_option( '_myathletik_sitemap_cache_updated_at', '' ) );
	$entry['lastmod'] = gmdate(
		'Y-m-d H:i:s',
		max( (int) $current, myathletik_rank_math_core_sitemap_baseline(), $cache_release )
	);

	return $entry;
}
add_filter( 'rank_math/sitemap/index/entry', 'myathletik_rank_math_page_sitemap_index_lastmod', 20, 3 );
