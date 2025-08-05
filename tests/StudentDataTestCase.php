<?php
 
namespace Tests;
 
use Orchestra\Testbench\TestCase;
use src\Providers\StudentDataServiceProvider;

class StudentDataTestCase extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            StudentDataServiceProvider::class,
        ];
    }
}