<?php
class DashboardController extends Controller
{
    // index.php?pagina=dashboard
    public function index(): void
    {
        Auth::exigirLogin();
        $this->view('dashboard');
    }
}