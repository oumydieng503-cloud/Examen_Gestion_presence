<!-- student/dashboard.blade.php -->
@extends('layouts.student')

@section('content')
<div class="container-fluid px-4">
    <!-- En-tête avec bienvenue (sans nom ajouté) -->
    <div class="welcome-card mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="fw-bold mb-1">Espace Étudiant</h2>
                <p class="text-white-50 mb-0">
                    <i class="bi bi-grid-3x3-gap-fill me-1"></i>
                    Dashboard / Aperçu
                </p>
            </div>
            <div class="col-auto">
                <div class="student-badge">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ auth()->user()->name }}
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques en 3 colonnes -->
    <div class="row g-4 mb-4">
        <!-- Présences -->
        <div class="col-md-4">
            <div class="stat-card presence-card">
                <div class="stat-card-inner">
                    <div class="stat-icon bg-soft-success">
                        <i class="bi bi-check-circle-fill text-success"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Présences</span>
                        <div class="stat-value">{{ $totalPresences ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Absences -->
        <div class="col-md-4">
            <div class="stat-card absence-card">
                <div class="stat-card-inner">
                    <div class="stat-icon bg-soft-danger">
                        <i class="bi bi-x-circle-fill text-danger"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Absences</span>
                        <div class="stat-value">{{ $totalAbsences ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Taux -->
        <div class="col-md-4">
            <div class="stat-card taux-card">
                <div class="stat-card-inner">
                    <div class="stat-icon bg-soft-primary">
                        <i class="bi bi-pie-chart-fill text-primary"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Taux</span>
                        <div class="stat-value">{{ $tauxPresence ?? 0 }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre de progression -->
    <div class="progress-card mb-4">
        <div class="progress-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-graph-up-arrow me-2"></i>
                Mon taux de présence
            </h5>
            <span class="progress-percentage">{{ $tauxPresence ?? 0 }}%</span>
        </div>
        <div class="progress mt-3" style="height: 12px; border-radius: 100px;">
            <div class="progress-bar bg-success rounded-pill" 
                 style="width: {{ $tauxPresence ?? 0 }}%;
                        background: linear-gradient(90deg, #28a745, #20c997);">
            </div>
        </div>
    </div>

    <!-- Lien vers mes présences -->
    <div class="navigation-card">
        <div class="navigation-content">
            <div class="d-flex align-items-center">
                <div class="nav-icon bg-soft-info">
                    <i class="bi bi-calendar-check text-info"></i>
                </div>
                <div class="ms-3">
                    <h5 class="fw-semibold mb-1">Mes présences</h5>
                    <p class="text-muted small mb-0">Consultez votre historique</p>
                </div>
            </div>
            <a href="{{ route('student.presences') }}" class="nav-btn">
                Voir
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Variables */
    :root {
        --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        --hover-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
        --border-radius: 20px;
    }

    /* Carte de bienvenue */
    .welcome-card {
        background: linear-gradient(135deg, #4158D0, #C850C0);
        padding: 2rem 2rem;
        border-radius: var(--border-radius);
        color: white;
        box-shadow: var(--card-shadow);
    }

    .student-badge {
        background: rgba(255, 255, 255, 0.15);
        padding: 0.6rem 1.5rem;
        border-radius: 50px;
        font-weight: 500;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Cartes statistiques */
    .stat-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--hover-shadow);
    }

    .stat-card-inner {
        padding: 1.8rem;
        display: flex;
        align-items: center;
        gap: 1.2rem;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .bg-soft-success {
        background: rgba(40, 167, 69, 0.1);
    }

    .bg-soft-danger {
        background: rgba(220, 53, 69, 0.1);
    }

    .bg-soft-primary {
        background: rgba(13, 110, 253, 0.1);
    }

    .bg-soft-info {
        background: rgba(23, 162, 184, 0.1);
    }

    .stat-label {
        color: #6c757d;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .stat-value {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2d3748;
        line-height: 1.2;
        margin-top: 0.2rem;
    }

    /* Carte progression */
    .progress-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.8rem;
        box-shadow: var(--card-shadow);
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .progress-percentage {
        font-size: 1.5rem;
        font-weight: 700;
        color: #28a745;
    }

    /* Carte navigation */
    .navigation-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .navigation-content {
        padding: 1.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .nav-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .nav-btn {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .nav-btn:hover {
        background: linear-gradient(135deg, #0b5ed7, #0a58ca);
        color: white;
        transform: translateX(2px);
    }

    /* Progress bar personnalisée */
    .progress {
        background-color: #e9ecef;
        border-radius: 100px;
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 100px;
        transition: width 0.6s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .welcome-card {
            padding: 1.5rem;
        }
        
        .student-badge {
            padding: 0.5rem 1rem;
        }
        
        .stat-card-inner {
            padding: 1.5rem;
        }
        
        .stat-value {
            font-size: 1.8rem;
        }
        
        .navigation-content {
            flex-direction: column;
            gap: 1rem;
            align-items: start;
        }
        
        .nav-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection