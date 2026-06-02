<?php

namespace App\Models;

class Blog
{
    public ?int $id = null;
    public string $title;
    public string $description;
    public string $image;
    public string $category;
    public string $publish_date;
}
