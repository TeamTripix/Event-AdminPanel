<?php
$thumbnails = [
    'assets/hero-conference.jpg',
    '/assets/hero-concert.jpg',
    'http://example.com/image.jpg',
    'uploads/events/123.jpg',
    ''
];

foreach ($thumbnails as $t) {
    $thumbnail = $t ?: '/assets/hero-concert.jpg';
    if (!preg_match('/^(http|\/)/', $thumbnail)) {
        $thumbnail = '/' . $thumbnail;
    }
    echo "Original: '$t' -> Result: '$thumbnail'\n";
}
