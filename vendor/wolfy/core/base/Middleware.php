<?php

namespace wolfy\base;

interface Middleware
{
    public function handle(): void;
}