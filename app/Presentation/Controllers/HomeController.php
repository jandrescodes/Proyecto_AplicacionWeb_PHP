<?php

declare(strict_types=1);

namespace App\Presentation\Controllers;

use Core\View;
use App\Presentation\ViewModels\EmptyViewModel;

final class HomeController
{
    public function index(): void
    {
        View::renderWith('home', new EmptyViewModel());
    }
}
