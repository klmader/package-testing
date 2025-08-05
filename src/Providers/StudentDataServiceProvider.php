<?php
 
namespace src\Providers;
 
use Illuminate\Support\ServiceProvider;
 
class StudentDataServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands(
                commands: [
                    DataTransferObjectMakeCommand::class,
                ],
            );
        }
    }
}