<?php
/*
	CSS value sanitizer functions.

	Security note: these fields (both the admin Defaults-tab settings and,
	separately, the shortcode's own color/background/width/etc. attributes
	and the per-page azrcrv-pi-color/azrcrv-pi-background custom fields) all
	end up concatenated into a generated `style='...'` HTML attribute.
	esc_attr() only prevents a value from breaking OUT of that attribute
	(e.g. via a stray quote) - it does nothing to stop a value smuggling in
	extra CSS *declarations* once inside it, since characters like `;`, `:`
	and letters are all perfectly valid, unescaped attribute content. A
	background value of `#007fff; border: 3px solid red` sails straight
	through esc_attr() and is rendered as two real CSS declarations.

	Each function below validates a value against the specific shape that
	CSS property can legitimately take, and returns an empty string for
	anything that doesn't match - not a "cleaned" or partially-stripped
	version of it. A value either matches a known-safe shape and is used
	as-is, or it's discarded outright; there is no attempt to salvage a
	malformed value, since a partial-strip approach is exactly how these
	filters tend to grow bypasses over time.
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\PageIndex;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Sanitize a CSS <color> value: a hex triplet/sextet, an rgb()/rgba()/
 * hsl()/hsla() function with only numeric/percentage arguments, or a plain
 * alphabetic keyword (e.g. 'red', 'transparent').
 */
function sanitize_css_color( $value ) {

	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( preg_match( '/^#[0-9a-fA-F]{3}(?:[0-9a-fA-F]{3})?$/', $value ) ) {
		return $value;
	}

	if ( preg_match( '/^[a-zA-Z]{3,30}$/', $value ) ) {
		return strtolower( $value );
	}

	if ( preg_match( '/^(rgb|rgba|hsl|hsla)\(\s*\d{1,3}(?:\.\d+)?%?\s*,\s*\d{1,3}(?:\.\d+)?%?\s*,\s*\d{1,3}(?:\.\d+)?%?\s*(?:,\s*(?:0|1|0?\.\d+)\s*)?\)$/', $value ) ) {
		return $value;
	}

	return '';
}

/**
 * Sanitize a single CSS <length>/<percentage> value (e.g. width, height),
 * or one of a small set of allowed keywords.
 */
function sanitize_css_dimension( $value, $allowed_keywords = array( 'auto' ) ) {

	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( in_array( strtolower( $value ), $allowed_keywords, true ) ) {
		return strtolower( $value );
	}

	if ( preg_match( '/^-?\d{1,6}(?:\.\d{1,4})?(?:px|em|rem|%|vh|vw|vmin|vmax|pt|ex|ch)$/', $value ) ) {
		return $value;
	}

	return '';
}

/**
 * Sanitize a CSS line-height value: a dimension (per sanitize_css_dimension)
 * OR a bare unitless multiplier (e.g. '1.5'), which is valid CSS for
 * line-height specifically.
 */
function sanitize_css_line_height( $value ) {

	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( preg_match( '/^\d{1,3}(?:\.\d{1,4})?$/', $value ) ) {
		return $value;
	}

	return sanitize_css_dimension( $value, array( 'normal' ) );
}

/**
 * Sanitize a CSS box value (margin/padding): one to four space-separated
 * dimensions (e.g. '3px 2px 3px 2px'). If any component doesn't validate,
 * or there are more than four components, the whole value is rejected.
 */
function sanitize_css_box( $value ) {

	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	$parts = preg_split( '/\s+/', $value );

	if ( count( $parts ) > 4 ) {
		return '';
	}

	$clean = array();

	foreach ( $parts as $part ) {
		$sanitized = sanitize_css_dimension( $part, array() );
		if ( '' === $sanitized ) {
			return '';
		}
		$clean[] = $sanitized;
	}

	return implode( ' ', $clean );
}

/**
 * Sanitize a value against a fixed, lower-cased keyword allowlist.
 */
function sanitize_css_keyword( $value, $allowed ) {
	$value = strtolower( trim( (string) $value ) );
	return in_array( $value, $allowed, true ) ? $value : '';
}

/**
 * Sanitize a CSS text-align value.
 */
function sanitize_css_text_align( $value ) {
	return sanitize_css_keyword( $value, array( 'left', 'right', 'center', 'justify', 'start', 'end', 'initial', 'inherit' ) );
}

/**
 * Sanitize a CSS font-weight value: 100-900 in steps of 100, or a small
 * keyword allowlist.
 */
function sanitize_css_font_weight( $value ) {

	$value = strtolower( trim( (string) $value ) );

	if ( in_array( $value, array( 'normal', 'bold', 'bolder', 'lighter', 'initial', 'inherit' ), true ) ) {
		return $value;
	}

	if ( preg_match( '/^[1-9]00$/', $value ) ) {
		return $value;
	}

	return '';
}

/**
 * Sanitize a CSS border shorthand value: exactly "<width> <style> <color>"
 * (e.g. '3px solid red'), each component validated independently. Anything
 * that isn't exactly that three-token shape is rejected outright.
 */
function sanitize_css_border( $value ) {

	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	$parts = preg_split( '/\s+/', $value );

	if ( 3 !== count( $parts ) ) {
		return '';
	}

	list( $width, $style, $color ) = $parts;

	$width = sanitize_css_dimension( $width, array() );
	$style = sanitize_css_keyword( $style, array( 'none', 'hidden', 'dotted', 'dashed', 'solid', 'double', 'groove', 'ridge', 'inset', 'outset' ) );
	$color = sanitize_css_color( $color );

	if ( '' === $width || '' === $style || '' === $color ) {
		return '';
	}

	return "$width $style $color";
}
