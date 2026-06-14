<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $totalAnggota = Anggota::count();
        
        // Check DB Status
        try {
            DB::connection()->getPdo();
            $dbStatus = 'Connected';
            $dbMessage = 'Database berjalan normal';
            $dbBadge = 'success';
        } catch (\Exception $e) {
            $dbStatus = 'Disconnected';
            $dbMessage = $e->getMessage();
            $dbBadge = 'danger';
        }

        // Server Uptime / Active Info
        $serverIp = request()->server('SERVER_ADDR') ?? '127.0.0.1';
        $serverSoftware = request()->server('SERVER_SOFTWARE') ?? 'PHP Built-in Server';
        $serverTime = now()->format('H:i:s');
        $serverDate = now()->translatedFormat('d F Y');
        
        return view('dashboard', compact(
            'totalAnggota', 
            'dbStatus', 
            'dbMessage', 
            'dbBadge', 
            'serverIp', 
            'serverSoftware', 
            'serverTime', 
            'serverDate'
        ));
    }

    /**
     * Display Server Monitoring metrics.
     */
    public function monitoring()
    {
        $totalAnggota = Anggota::count();
        
        // Database checks
        try {
            $dbName = DB::connection()->getDatabaseName();
            $dbDriver = DB::connection()->getDriverName();
            DB::connection()->getPdo();
            $dbStatus = 'Connected';
            $dbBadge = 'success';
        } catch (\Exception $e) {
            $dbName = env('DB_DATABASE', 'unknown');
            $dbDriver = 'mysql';
            $dbStatus = 'Disconnected';
            $dbBadge = 'danger';
        }

        $serverName = env('APP_SERVER_NAME', 'CloudWorkspace-Default-Node');
        $environment = env('APP_ENV', 'local');
        $phpVersion = PHP_VERSION;
        $serverPort = request()->server('SERVER_PORT') ?? '8000';
        $serverProtocol = request()->server('SERVER_PROTOCOL') ?? 'HTTP/1.1';
        $serverTime = now()->format('Y-m-d H:i:s');

        return view('monitoring', compact(
            'totalAnggota',
            'dbStatus',
            'dbBadge',
            'dbName',
            'dbDriver',
            'serverName',
            'environment',
            'phpVersion',
            'serverPort',
            'serverProtocol',
            'serverTime'
        ));
    }
}
