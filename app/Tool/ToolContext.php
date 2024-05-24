<?php

namespace App\Tool;

class ToolContext
{
    public function init($app)
    {
        $app->bind(ToolRepositoryInterface::class, function ($app) {
            return new ToolRepositoryImpl();
        });
    }
}
