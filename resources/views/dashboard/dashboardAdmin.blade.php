<!-- dashboardAdmin.blade -->
@extends('layouts.admin')

@section('content')
<div class="row g-4">
    <!-- Cartes statistiques -->
    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-title">Étudiants</div>
                    <div class="stat-number">{{ $totalEtudiants ?? 0 }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                    <i class="bi bi-people-fill text-primary fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-title">Enseignants</div>
                    <div class="stat-number">{{ $totalEnseignants ?? 0 }}</div>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                    <i class="bi bi-person-badge-fill text-success fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-title">Classes</div>
                    <div class="stat-number">{{ $totalClasses ?? 0 }}</div>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                    <i class="bi bi-building text-warning fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-title">Absences</div>
                    <div class="stat-number">{{ $totalAbsents ?? 0 }}</div>
                </div>
                <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                    <i class="bi bi-calendar-x-fill text-danger fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Taux de présence -->
    <div class="col-md-6">
        <div class="dashboard-card">
            <h5 class="fw-bold mb-4">Taux de présence global</h5>
            
            <div class="mb-4">
                <span class="display-6 fw-bold">{{ $taux ?? 0 }}%</span>
                <span class="text-muted ms-2">/ mois</span>
            </div>

            <div class="progress" style="height: 10px;">
                <div class="progress-bar bg-success" 
                     style="width: {{ $totalPresences ?? 0 }}%"></div>
            </div>
        </div>
    </div>

    <!-- Dernières activités -->
    <div class="col-md-6">
        <div class="dashboard-card">
            <h5 class="fw-bold mb-4">Dernières activités</h5>
            
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                    <i class="bi bi-person-plus text-primary"></i>
                </div>
                <div>
                    <p class="mb-0 fw-medium">Nouvel étudiant inscrit</p>
                    <small class="text-muted">Il y a 2 heures</small>
                </div>
            </div>

            <div class="d-flex align-items-center mb-3">
                <div class="bg-success bg-opacity-10 p-2 rounded-circle me-3">
                    <i class="bi bi-pencil text-success"></i>
                </div>
                <div>
                    <p class="mb-0 fw-medium">Cours mis à jour</p>
                    <small class="text-muted">Il y a 5 heures</small>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 p-2 rounded-circle me-3">
                    <i class="bi bi-calendar-check text-warning"></i>
                </div>
                <div>
                    <p class="mb-0 fw-medium">Présences enregistrées</p>
                    <small class="text-muted">Hier</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Vos scripts personnalisés ici
</script>
@endpush