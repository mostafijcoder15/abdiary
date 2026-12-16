<?php

namespace App\Http\Middleware;

use Closure;

class MonthlyPaymentCronJobToken
{
    public function handle($request, Closure $next)
    {
        $cron_job_token =$request->header('Abdiary-Monthly-Payment-Status-Token');

        if($cron_job_token=='V6YIYqjvMUMCu4jweuofkkesEhqCF6FFjmVARz6dFvuGcQpyUOZzk30mWPABi7AiVtDTYBMBJZhMosTafIjuAdb'){
            return $next($request);
        }else{
            abort(404);
        }

    }
}
