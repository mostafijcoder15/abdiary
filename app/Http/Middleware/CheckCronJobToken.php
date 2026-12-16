<?php

namespace App\Http\Middleware;

use Closure;

class CheckCronJobToken
{
    public function handle($request, Closure $next)
    {
        $cron_job_token =$request->header('Arbitration-Case-Next-Date-Token');

        if($cron_job_token=='V6YIYqjvMUMCu4jweuofkkesEhqCF6FFjmVARz6dFvuGcQpyUOZzk30mWPABi7AiVtDTYBMBJZhMosTafIjuR'){
            return $next($request);
        }else{
            abort(404);
        }

    }
}
