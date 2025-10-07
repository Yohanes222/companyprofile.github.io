<?php
function simpleCipher($text, $key) {
    $result = '';
    $key = ord('') % 26; // Ensure the key is within the range of the alphabet

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];

        if (ctype_alpha($char)) {
            $offset = ctype_upper($char) ? 65 : 97;
            $result .= chr((ord($char) + $key - $offset) % 26 + $offset);
        } else {
            $result .= $char; // Non-alphabetic characters remain unchanged
        }
    }

    return $result;
}

// Example usage
$plainText = "Hello World!";
$key = 'KEY';
$cipherText = simpleCipher($plainText, $key);

echo "Plaintext: $plainText\n";
echo "Ciphertext: $cipherText\n";
?>

<br>
<?php
$key = -3;
$cipherText = simpleCipher($plainText, $key);

echo "Plaintext: $plainText\n";
echo "Ciphertext: $cipherText\n";
?>