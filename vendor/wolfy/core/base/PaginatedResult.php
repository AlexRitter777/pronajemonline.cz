<?php

namespace wolfy\base;

use wolfy\libs\Pagination;

final readonly class PaginatedResult
{ 
    
    public function __construct(
        public Pagination $pagination,
        public array $records
    ){
    }


    

}