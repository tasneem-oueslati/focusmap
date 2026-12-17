<!-- resources/views/index.html -->
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-2 d-none d-md-block bg-light sidebar">
      <div class="sidebar-sticky">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link active" href="#">Mes Objectifs</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Carte</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Calendrier</a>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Main Content -->
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tableau de Bord</h1>
        <button class="btn btn-primary" id="newGoalBtn">Nouvel Objectif</button>
      </div>

      <div class="row">
        <!-- Goals List -->
        <div class="col-md-8">
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Mes Objectifs</h6>
            </div>
            <div class="card-body" id="goalsList">
              <!-- Dynamically loaded -->
            </div>
          </div>
        </div>

        <!-- Progress Summary -->
        <div class="col-md-4">
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Progression</h6>
            </div>
            <div class="card-body">
              <canvas id="progressChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>