<?php 
declare(strict_types=1);

function calculateSessionTotal(
    float $sessionPrice,
    int $extraPhotos,
    float $pricePerPhoto
): float {
    return $sessionPrice + ($extraPhotos * $pricePerPhoto);
}

/*echo 'The total cost of the photography session is: '
    . calculateSessionTotal(160.00, 3, 10.00);
*/
/*echo 'The total cost of the photography session is: '
    . calculateSessionTotal("160.00", "3", "10.00");

*/
echo 'The total cost of the photography session is: '
    . calculateSessionTotal((float)"160.00", (int)"3", (float)"10.00");