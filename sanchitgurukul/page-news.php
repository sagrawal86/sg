<?php
/**
 * Template Name: TechNews Aggregator
 * Description: Aggregates trusted RSS feeds (vendor & cybersecurity) with a whitelist, caching (120 minutes), pagination (tech_page), search and filters.
 *
 * Usage:
 * 1. Save as /wp-content/themes/your-active-theme/page-technews-aggregator.php
 * 2. Create a Page in WP and assign the "TechNews Aggregator" template.
 * 3. Verify feed URLs and modify $feeds_default or $feeds_map below as needed.
 *
 * Security: Only feeds whose host matches $allowed_hosts will be fetched.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

/* ------------------ CONFIG ------------------ */

// Cache duration: 120 minutes = 2 hours
$cache_minutes = 120;

// Per-feed and total limits
$items_per_feed  = 6;
$max_items_total = 60;

// Pagination: items per page shown on server side
$per_page = 11;

/* ---------------- Trusted feeds (edit only with official feeds you verify) ---------------- */
$feeds_default = array(
	// Cisco (newsroom/security)
	'https://newsroom.cisco.com/rss-feeds',
	'https://sec.cloudapps.cisco.com/security/center/rss.x?i=44',

	// Palo Alto Networks
	'https://www.paloaltonetworks.com/blog/feed',
	'https://unit42.paloaltonetworks.com/feed/',

	// Zscaler
	'https://www.zscaler.com/blogs/feed',

	// Canonical / Ubuntu
	'https://ubuntu.com/blog/feed',
	'https://ubuntu.com/security/notices.rss',

	// Red Hat
	'https://www.redhat.com/en/blog/rss.xml',
	'https://developers.redhat.com/blog/feed',

	// Authorities & high-quality security reporting
	'https://krebsonsecurity.com/feed/',
	'https://isc.sans.edu/rssfeed.xml',
	'https://feeds.feedburner.com/TheHackersNews',
	'https://www.cisa.gov/about/rss.xml',
);

// Optional page-slug => feed-list mapping (for category-specific pages)
$feeds_map = array(
	// 'tutorials-cat' => array( 'https://www.smashingmagazine.com/feed/', 'https://css-tricks.com/feed/' ),
	// 'cisco-news' => array( 'https://newsroom.cisco.com/rss-feeds', 'https://sec.cloudapps.cisco.com/security/center/rss.x?i=44' ),
);

/* ---------------- Allowed hosts whitelist ---------------- */
$allowed_hosts = array(
	'newsroom.cisco.com',
	'sec.cloudapps.cisco.com',
	'paloaltonetworks.com',
	'unit42.paloaltonetworks.com',
	'zscaler.com',
	'ubuntu.com',
	'www.redhat.com',
	'developers.redhat.com',
	'krebsonsecurity.com',
	'isc.sans.edu',
	'feeds.feedburner.com',
	'www.cisa.gov',
);

/* ---------------- Helper: fetch & aggregate feeds (uses transient cache) ---------------- */
if ( ! function_exists( 'sg_fetch_aggregate_feeds_strict' ) ) {
	function sg_fetch_aggregate_feeds_strict( $feeds, $items_per_feed, $max_total, $cache_minutes, $allowed_hosts ) {
		// Build unique cache key per feed list
		$cache_key = 'sg_technews_' . md5( implode( '|', $feeds ) . '|' . intval( $items_per_feed ) . '|' . intval( $max_total ) );

		$cached = get_transient( $cache_key );
		if ( $cached && is_array( $cached ) ) {
			return $cached;
		}

		if ( ! function_exists( 'fetch_feed' ) ) {
			include_once ABSPATH . WPINC . '/feed.php';
		}

		$all_items = array();

		foreach ( $feeds as $feed_url ) {
			if ( empty( $feed_url ) ) {
				continue;
			}

			$host = parse_url( $feed_url, PHP_URL_HOST );
			if ( ! $host ) {
				continue;
			}
			$host = preg_replace( '/^www\\./', '', strtolower( $host ) );

			// Strict whitelist check: only fetch if host allowed
			if ( ! in_array( $host, $allowed_hosts, true ) ) {
				continue;
			}

			try {
				$rss = fetch_feed( $feed_url );
				if ( is_wp_error( $rss ) ) {
					continue;
				}

				$maxitems  = $rss->get_item_quantity( $items_per_feed );
				$rss_items = $rss->get_items( 0, $maxitems );

				foreach ( $rss_items as $it ) {
					$title = trim( $it->get_title() );
					$link  = trim( $it->get_link() );
					$date  = $it->get_date( 'U' ) ? intval( $it->get_date( 'U' ) ) : 0;
					$desc  = $it->get_description() ? wp_strip_all_tags( $it->get_description() ) : '';

					// Try to extract image from enclosure or content
					$thumb     = '';
					$enclosure = $it->get_enclosure();
					if ( $enclosure && method_exists( $enclosure, 'get_link' ) && $enclosure->get_link() ) {
						$thumb = esc_url_raw( $enclosure->get_link() );
					} else {
						if ( method_exists( $it, 'get_content' ) && $content = $it->get_content() ) {
							if ( preg_match( '/<img[^>]+src=(?:\\\'|\\")([^\\\'"]+)(?:\\\'|\\")/i', $content, $m ) ) {
								$thumb = esc_url_raw( $m[1] );
							}
						}
					}

					$all_items[] = array(
						'title'  => $title,
						'link'   => $link,
						'date'   => $date,
						'desc'   => $desc,
						'thumb'  => $thumb,
						'source' => $host,
					);
				}
			} catch ( Exception $e ) {
				continue;
			}
		}

		// sort by date desc
		usort( $all_items, function( $a, $b ) {
			return $b['date'] <=> $a['date'];
		} );

		// dedupe by link and limit to $max_total
		$seen     = array();
		$filtered = array();
		foreach ( $all_items as $it ) {
			if ( empty( $it['link'] ) ) {
				continue;
			}
			if ( isset( $seen[ $it['link'] ] ) ) {
				continue;
			}
			$seen[ $it['link'] ] = true;
			$filtered[]          = $it;
			if ( count( $filtered ) >= $max_total ) {
				break;
			}
		}

		// set transient
		set_transient( $cache_key, $filtered, max( 60, intval( $cache_minutes ) ) * MINUTE_IN_SECONDS );

		return $filtered;
	}
}

/* ---------------- Determine feed set for this page ---------------- */
$page_slug = get_post_field( 'post_name', get_post() );
$feeds     = isset( $feeds_map[ $page_slug ] ) ? $feeds_map[ $page_slug ] : $feeds_default;

/* ---------------- Fetch aggregated items ---------------- */
$aggregated  = sg_fetch_aggregate_feeds_strict( $feeds, $items_per_feed, $max_items_total, $cache_minutes, $allowed_hosts );
$total_items = is_array( $aggregated ) ? count( $aggregated ) : 0;

/* ---------------- Server-side pagination (custom param 'tech_page') ---------------- */
$paged = isset( $_GET['tech_page'] ) ? max( 1, intval( $_GET['tech_page'] ) ) : 1;
$start = ( $paged - 1 ) * $per_page;
$paginated_slice = array_slice( $aggregated, $start, $per_page );
$total_pages = ( $per_page > 0 ) ? ceil( $total_items / $per_page ) : 1;

/* ---------------- Small helper to build pagination links ---------------- */
function sg_query_link( $page_num ) {
	if ( $page_num <= 1 ) {
		return esc_url( remove_query_arg( 'tech_page' ) );
	}
	return esc_url( add_query_arg( 'tech_page', $page_num ) );
}

?>
<main id="primary" class="site-main container" style="max-width:1180px;margin:0 auto;padding:28px;">
	<header style="text-align:center;margin-bottom:18px;">
		<h1 style="margin:0 0 6px;font-size:2rem;"><?php the_title(); ?></h1>
		<p style="color:#666;margin:0;">Fresh tech, security & vendor updates — aggregated from trusted sources. Last updated: <?php echo date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), current_time( 'timestamp' ) ); ?></p>
		<p style="color:#888;margin-top:8px;">Total articles: <strong><?php echo esc_html( $total_items ); ?></strong></p>
	</header>

	<?php if ( empty( $aggregated ) ) : ?>
		<div style="padding:18px;background:#fff;border:1px solid #eee;border-radius:10px;">No news available right now. Please verify feed URLs in the template or try again later.</div>
	<?php else : ?>
		<!-- Controls -->
		<div style="display:flex;gap:12px;align-items:center;margin-bottom:14px;flex-wrap:wrap;">
			<input id="technews-search" type="search" placeholder="Search title, description, source..." style="flex:1;max-width:540px;padding:10px;border-radius:8px;border:1px solid #ddd;">
			<select id="technews-source-filter" style="padding:10px;border-radius:8px;border:1px solid #ddd;">
				<option value="">All sources</option>
				<?php
				// build unique source list from aggregated
				$srcs = array();
				foreach ( $aggregated as $it ) {
					$srcs[ $it['source'] ] = true;
				}
				ksort( $srcs );
				foreach ( array_keys( $srcs ) as $s ) {
					echo '<option value="' . esc_attr( $s ) . '">' . esc_html( $s ) . '</option>';
				}
				?>
			</select>

			<div style="margin-left:auto;">
				<?php if ( $total_pages > 1 ) : ?>
					<nav aria-label="TechNews pagination" style="display:inline-block;">
						<?php if ( $paged > 1 ) : ?>
							<a href="<?php echo sg_query_link( $paged - 1 ); ?>" style="margin-right:8px;padding:8px 12px;border-radius:8px;border:1px solid #ddd;text-decoration:none;">← Previous</a>
						<?php endif; ?>
						<?php if ( $paged < $total_pages ) : ?>
							<a href="<?php echo sg_query_link( $paged + 1 ); ?>" style="padding:8px 12px;border-radius:8px;border:1px solid #ddd;text-decoration:none;">Next →</a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</div>
		</div>

		<!-- Grid -->
		<div id="technews-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
			<?php
			$i = $start;
			foreach ( $paginated_slice as $it ) :
				$i++;
				$title  = esc_html( $it['title'] );
				$link   = esc_url( $it['link'] );
				$date   = $it['date'] ? date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $it['date'] ) : '';
				$desc   = esc_html( wp_trim_words( $it['desc'], $i === ( $start + 1 ) ? 40 : 18 ) );
				$thumb  = $it['thumb'] ? esc_url( $it['thumb'] ) : '';
				$source = esc_html( $it['source'] );
				?>
				<article class="technews-card" <?php if ( $i === ( $start + 1 ) ) echo 'data-first="true"'; ?> style="background:#fff;border:1px solid #eee;border-radius:10px;overflow:hidden;display:flex;flex-direction:column;transition:transform .28s ease,box-shadow .28s ease;">
					<?php if ( $thumb ) : ?>
						<a href="<?php echo $link; ?>" target="_blank" rel="noopener noreferrer" style="display:block;">
							<img src="<?php echo $thumb; ?>" alt="<?php echo $title; ?>" style="<?php echo $i == ( $start + 1 ) ? 'height:300px;object-fit:cover;width:100%;' : 'height:160px;object-fit:cover;width:100%;'; ?>display:block;">
						</a>
					<?php endif; ?>

					<div style="padding:14px 16px;flex:1;display:flex;flex-direction:column;">
						<a href="<?php echo $link; ?>" target="_blank" rel="noopener noreferrer" style="text-decoration:none;color:#0d2330;">
							<h3 style="margin:0 0 8px;font-size:<?php echo $i == ( $start + 1 ) ? '1.25rem' : '1.05rem'; ?>;line-height:1.3;"><?php echo $title; ?></h3>
						</a>

						<div style="font-size:13px;color:#8a8f96;margin-bottom:8px;">
							<?php echo $date ? esc_html( $date ) . ' • ' : ''; ?><span style="text-transform:lowercase;"><?php echo $source; ?></span>
						</div>

						<p style="margin:0 0 12px;color:#444;flex:1;"><?php echo $desc; ?></p>

						<div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;">
							<a href="<?php echo $link; ?>" target="_blank" rel="noopener noreferrer" style="color:#0f4c5c;font-weight:600;text-decoration:none;">Read original →</a>
							<span style="font-size:13px;color:#777;"><?php echo esc_html( $i ); ?></span>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<!-- Load more / Next page button -->
		<?php if ( $paged < $total_pages ) : ?>
			<div style="text-align:center;margin-top:20px;">
				<a href="<?php echo sg_query_link( $paged + 1 ); ?>" id="technews-next-page" style="padding:10px 18px;border-radius:8px;border:1px solid #dce6ea;background:#0f4c5c;color:#fff;text-decoration:none;display:inline-block;">Next page →</a>
			</div>
		<?php endif; ?>

		<style>
			.technews-card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(12,20,30,0.12); }
			@media (min-width:1000px) {
				#technews-grid { grid-template-columns: repeat(3, 1fr); }
				#technews-grid > article[data-first="true"] { grid-column: span 2; }
			}
			@media (max-width:999px) {
				#technews-grid { grid-template-columns: repeat(2, 1fr); }
			}
			@media (max-width:640px) {
				#technews-grid { grid-template-columns: 1fr; }
				#technews-grid > article[data-first="true"] { grid-column:auto; }
			}
		</style>

		<script>
			(function(){
				// Client-side search + source filter (works on currently loaded page slice)
				const input = document.getElementById('technews-search');
				const select = document.getElementById('technews-source-filter');
				const grid = document.getElementById('technews-grid');
				if (!grid) return;
				const cards = Array.from(grid.querySelectorAll('.technews-card'));

				function matchCard(card, q, src) {
					const txt = (card.innerText || '').toLowerCase();
					if (src && src !== '') {
						const meta = card.querySelector('div[style*="font-size:13px"]') || {};
						const source = (meta.innerText || '').toLowerCase();
						if (!source.includes(src.toLowerCase())) return false;
					}
					if (!q) return true;
					return txt.indexOf(q.toLowerCase()) !== -1;
				}

				function applyFilters() {
					const q = input.value.trim();
					const src = select.value;
					cards.forEach(c => {
						c.style.display = matchCard(c, q, src) ? '' : 'none';
					});
				}

				input.addEventListener('input', applyFilters);
				select.addEventListener('change', applyFilters);
			})();
		</script>
	<?php endif; ?>

</main>

<?php
get_footer();
