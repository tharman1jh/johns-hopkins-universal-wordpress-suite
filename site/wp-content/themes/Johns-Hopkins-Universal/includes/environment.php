<?php
/**
 * Environment helpers for the Johns Hopkins Universal theme suite.
 *
 * Canonical environments:
 * - local: http://localhost:8882/
 * - dev:   http://devsites.jhu.edu/
 * - test:  https://testsites.jhu.edu/ (University/Enterprise/Medicine)
 * - prod:  https://sites.jhu.edu/     (University/Enterprise/Medicine)
 *
 * The global environment is resolved from WP_ENVIRONMENT_TYPE (or an explicit
 * JHU_WP_ENVIRONMENT override) and normalized to: local|dev|test|prod.
 */

if ( ! defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'jhu_get_site_environment' ) ) {
    /**
     * Get the normalized site environment.
     *
     * @return string local|dev|test|prod
     */
    function jhu_get_site_environment() {
        $env = '';

        if ( defined( 'JHU_WP_ENVIRONMENT' ) && is_string( JHU_WP_ENVIRONMENT ) && JHU_WP_ENVIRONMENT !== '' ) {
            $env = JHU_WP_ENVIRONMENT;
        } elseif ( function_exists( 'wp_get_environment_type' ) ) {
            $env = (string) wp_get_environment_type();
        } elseif ( defined( 'WP_ENVIRONMENT_TYPE' ) ) {
            $env = (string) WP_ENVIRONMENT_TYPE;
        }

        $env = strtolower( trim( $env ) );

        switch ( $env ) {
            case 'local':
                return 'local';
            case 'dev':
            case 'development':
                return 'dev';
            case 'test':
            case 'testing':
            case 'stage':
            case 'staging':
                return 'test';
            case 'prod':
            case 'production':
            default:
                // Fall back to host detection when WP reports production/default.
                $host = jhu_get_request_host();
                if ( $host === 'localhost' || strpos( $host, 'localhost:' ) === 0 || $host === '127.0.0.1' ) {
                    return 'local';
                }
                if ( $host !== '' && strpos( $host, 'devsites.' ) !== false ) {
                    return 'dev';
                }
                if ( $host !== '' && strpos( $host, 'testsites.' ) !== false ) {
                    return 'test';
                }
                if ( $host !== '' && ( strpos( $host, 'sites.jhu.edu' ) !== false || strpos( $host, 'sites.jh.edu' ) !== false || strpos( $host, 'sites.jhmi.edu' ) !== false ) ) {
                    return 'prod';
                }
                return ( $env === '' ) ? 'prod' : 'prod';
        }
    }
}

if ( ! function_exists( 'jhu_is_environment' ) ) {
    function jhu_is_environment( $expected ) {
        return jhu_get_site_environment() === strtolower( (string) $expected );
    }
}

if ( ! function_exists( 'jhu_is_local_env' ) ) {
    function jhu_is_local_env() {
        return jhu_is_environment( 'local' );
    }
}

if ( ! function_exists( 'jhu_is_dev_env' ) ) {
    function jhu_is_dev_env() {
        return jhu_is_environment( 'dev' );
    }
}

if ( ! function_exists( 'jhu_is_test_env' ) ) {
    function jhu_is_test_env() {
        return jhu_is_environment( 'test' );
    }
}

if ( ! function_exists( 'jhu_is_prod_env' ) ) {
    function jhu_is_prod_env() {
        return jhu_is_environment( 'prod' );
    }
}

if ( ! function_exists( 'jhu_get_request_host' ) ) {
    function jhu_get_request_host() {
        $host = '';
        if ( isset( $_SERVER['HTTP_HOST'] ) ) {
            $host = strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) );
        } elseif ( isset( $_SERVER['SERVER_NAME'] ) ) {
            $host = strtolower( sanitize_text_field( wp_unslash( $_SERVER['SERVER_NAME'] ) ) );
        }
        return $host;
    }
}

if ( ! function_exists( 'jhu_get_environment_base_url' ) ) {
    /**
     * Base URL for the current environment.
     *
     * University/Enterprise/Medicine share the same test/prod platform hosts.
     *
     * @param string $family university|enterprise|medicine (accepted for future use)
     * @return string
     */
    function jhu_get_environment_base_url( $family = 'university' ) {
        $family = strtolower( (string) $family );
        switch ( jhu_get_site_environment() ) {
            case 'local':
                return 'http://localhost:8882';
            case 'dev':
                return 'http://devsites.jhu.edu';
            case 'test':
                return 'https://testsites.jhu.edu';
            case 'prod':
            default:
                return 'https://sites.jhu.edu';
        }
    }
}

if ( ! function_exists( 'jhu_get_environment_hosts' ) ) {
    /**
     * Known platform hosts for an environment (used for env-agnostic host matching).
     *
     * @return array<string>
     */
    function jhu_get_environment_hosts() {
        return array(
            'local' => array( 'localhost:8882', 'localhost' ),
            'dev'   => array( 'devsites.jhu.edu' ),
            'test'  => array( 'testsites.jhu.edu', 'testsites.jh.edu', 'testsites.jhmi.edu' ),
            'prod'  => array( 'sites.jhu.edu', 'sites.jh.edu', 'sites.jhmi.edu', 'www.jhu.edu', 'jhu.edu' ),
        );
    }
}

if ( ! function_exists( 'jhu_host_matches' ) ) {
    /**
     * Check if current host matches a site slug/host token across environments.
     *
     * Examples:
     *   jhu_host_matches('registrar') matches registrar.testsites.jhu.edu, registrar.sites.jhu.edu, registrar.jhu.edu, devsites.../registrar, localhost sites.
     *
     * @param string $needle Host token (e.g. 'registrar', 'tag', 'sightline').
     * @return bool
     */
    function jhu_host_matches( $needle ) {
        $needle = strtolower( (string) $needle );
        if ( $needle === '' ) {
            return false;
        }
        $host = jhu_get_request_host();
        if ( $host !== '' && strpos( $host, $needle ) !== false ) {
            return true;
        }
        // Also allow subdirectory installs on platform hosts (dev/local).
        $uri = isset( $_SERVER['REQUEST_URI'] ) ? strtolower( (string) $_SERVER['REQUEST_URI'] ) : '';
        if ( $uri !== '' && strpos( $uri, '/' . trim( $needle, '/' ) . '/' ) !== false ) {
            return true;
        }
        $site_url = strtolower( (string) site_url() );
        return ( $site_url !== '' && strpos( $site_url, $needle ) !== false );
    }
}

if ( ! function_exists( 'jhu_get_environment_config' ) ) {
    /**
     * Environment config exposed to scripts.
     *
     * @return array<string,mixed>
     */
    function jhu_get_environment_config() {
        return array(
            'env'     => jhu_get_site_environment(),
            'isLocal' => jhu_is_local_env(),
            'isDev'   => jhu_is_dev_env(),
            'isTest'  => jhu_is_test_env(),
            'isProd'  => jhu_is_prod_env(),
            'baseUrl' => jhu_get_environment_base_url(),
            'siteUrl' => home_url(),
        );
    }
}
