<?php
/**
 * Team query helpers (shared by team archive/page templates).
 *
 * @package Johns-Hopkins-Universal
 */

if ( ! function_exists( 'jhu_uwpt_get_team_query' ) ) {
	/**
	 * Build the Team query using Site Profile sorting settings.
	 *
	 * @return WP_Query
	 */
	function jhu_uwpt_get_team_query() {
		$site_profile_id = jhu_uwpt_get_page_id_by_slug( 'site-profile' );
		$manual_sort     = ( $site_profile_id && function_exists( 'get_field' ) )
			? (int) get_field( 'team_member_sorting', $site_profile_id )
			: 0;

		if ( 1 === $manual_sort ) {
			return new WP_Query(
				array(
					'post_type'      => 'team',
					'posts_per_page' => 200,
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
					'no_found_rows'  => true,
				)
			);
		}

		$query = new WP_Query(
			array(
				'post_type'      => 'team',
				'posts_per_page' => 200,
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);

		if ( $query instanceof WP_Query && is_array( $query->posts ) && ! empty( $query->posts ) ) {
			usort(
				$query->posts,
				static function ( $a, $b ) {
					$a_title = isset( $a->post_title ) ? (string) $a->post_title : '';
					$b_title = isset( $b->post_title ) ? (string) $b->post_title : '';
					$a_parts = explode( ',', $a_title );
					$b_parts = explode( ',', $b_title );
					$a_last  = trim( (string) end( $a_parts ) );
					$b_last  = trim( (string) end( $b_parts ) );
					return strcasecmp( $a_last, $b_last );
				}
			);
			$query->post = $query->posts[0];
		}

		return $query;
	}
}
