<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class SamplingController extends Controller
{
    public function index(): RedirectResponse
    {
        $pythonScript = base_path('python/app.py');

        if (file_exists($pythonScript) && !$this->isSamplerRunning()) {
            // Start Flask sampler in background on Windows.
            // Redirect output to avoid detached-console stdout errors.
            $command = 'cmd /c start "" /B cmd /c "python "' . $pythonScript . '" > NUL 2>&1"';
            @pclose(@popen($command, 'r'));
        }

      
    return redirect()->away('http://50.6.6.164:5000/');
    }

    private function isSamplerRunning(): bool
    {
        $connection = @fsockopen('127.0.0.1', 5000, $errno, $errstr, 1);

        if ($connection === false) {
            return false;
        }

        fclose($connection);
        return true;
    }
}
