<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('str_name_case'))
{
    /**
     * Converts a string to proper name case (title case with special handling for names)
     * 
     * @param string $string The input string to convert
     * @return string The properly cased string
     */
    function str_name_case($string)
    {
        if (empty($string)) {
            return $string;
        }

        // Convert to lowercase first
        $string = strtolower(trim($string));
        
        // Array of name prefixes and suffixes that should be lowercased
        $lowercase_words = array(
            'a', 'an', 'and', 'as', 'at', 'but', 'by', 'for', 'if', 'in', 'nor',
            'of', 'on', 'or', 'the', 'to', 'with', 'vs', 'via', 'de', 'di', 'da',
            'dos', 'das', 'do', 'del', 'el', 'la', 'los', 'las', 'van', 'von', 'y', 'e', 'o', 'u'
        );
        
        // Array of name parts that should be all uppercase
        $uppercase_words = array('I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X');
        
        // Handle special cases like O'Reilly, D'Angelo, etc.
        $string = preg_replace_callback("/\\b([a-z])([a-z']*)\\b/", function($matches) use ($lowercase_words, $uppercase_words) {
            $word = $matches[0];
            $lower_word = strtolower($word);
            
            // Skip empty strings
            if (empty($word)) {
                return $word;
            }
            
            // Handle all uppercase words (like roman numerals)
            if (in_array(strtoupper($word), $uppercase_words)) {
                return strtoupper($word);
            }
            
            // Don't capitalize words in the lowercase list unless they're the first word
            if (in_array($lower_word, $lowercase_words) && $matches[1] !== $string[0]) {
                return $lower_word;
            }
            
            // Handle names with apostrophes (O'Reilly, D'Angelo, etc.)
            if (strpos($word, "'") !== false) {
                $parts = explode("'", $word);
                $parts = array_map('ucfirst', $parts);
                return implode("'", $parts);
            }
            
            // Handle hyphenated names (Smith-Jones, etc.)
            if (strpos($word, '-') !== false) {
                $parts = explode('-', $word);
                $parts = array_map('ucfirst', $parts);
                return implode('-', $parts);
            }
            
            // Default: capitalize first letter
            return ucfirst($word);
        }, $string);
        
        // Always capitalize the first letter of the string
        $string = ucfirst($string);
        
        return $string;
    }
}
