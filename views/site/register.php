<?php
use yii\helpers\Url;
?>
<style>
.join-bg {
  min-height: 100vh;
  background: linear-gradient(120deg, #f8e7d3 0%, #f3f1ec 100%); /* warm beige gradient */
  display: flex;
  align-items: center;
  justify-content: center;
}
.join-title {
  color: #a67c52;
  font-weight: 700;
  letter-spacing: 0.5px;
}
.join-card {
  background: #fffaf6;
  border-radius: 1.2rem;
  box-shadow: 0 6px 32px 0 rgba(80, 60, 20, 0.10), 0 1.5px 4px 0 rgba(80, 60, 20, 0.08);
  transition: box-shadow 0.2s, transform 0.2s;
  border: none;
}
.join-card:hover {
  box-shadow: 0 12px 48px 0 rgba(80, 60, 20, 0.18), 0 2px 8px 0 rgba(80, 60, 20, 0.10);
  transform: translateY(-2px) scale(1.01);
}
.join-icon {
  color: #e0a243;
  background: #f8e7d3;
  border-radius: 50%;
  padding: 0.7rem;
  box-shadow: 0 2px 8px 0 rgba(224, 162, 67, 0.10);
  margin-bottom: 1rem;
  display: inline-block;
}
.btn-join {
  background: #a67c52;
  color: #fff;
  border: none;
  font-weight: 600;
  transition: background 0.2s, box-shadow 0.2s;
  box-shadow: 0 2px 8px 0 rgba(166, 124, 82, 0.10);
}
.btn-join:hover, .btn-join:focus {
  background: #8d653b;
  color: #fff;
  box-shadow: 0 4px 16px 0 rgba(166, 124, 82, 0.18);
}
</style>
<div class="join-bg py-5">
  <div class="w-100" style="max-width:900px;">
    <h2 class="mb-4 fw-bold text-center join-title">Join RoomLink</h2>
    <div class="row g-4 justify-content-center w-100 mx-auto">
      <div class="col-12 col-md-6">
        <div class="card h-100 join-card text-center p-4 card-hover">
          <div class="mb-3">
            <span class="join-icon"><i class="bi bi-mortarboard-fill display-5"></i></span>
          </div>
          <h4 class="fw-bold mb-1">I'm a Student</h4>
          <div class="text-muted mb-3">Browse and request rooms, connect with agents.</div>
          <a href="<?= Url::to(['site/register-student']) ?>" class="btn btn-join btn-lg w-100 rounded-pill">Register as Student</a>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="card h-100 join-card text-center p-4 card-hover">
          <div class="mb-3">
            <span class="join-icon"><i class="bi bi-briefcase-fill display-5"></i></span>
          </div>
          <h4 class="fw-bold mb-1">I'm an Agent (Dalali)</h4>
          <div class="text-muted mb-3">List rooms, manage requests, communicate with students.</div>
          <a href="<?= Url::to(['site/register-agent']) ?>" class="btn btn-join btn-lg w-100 rounded-pill">Register as Agent</a>
        </div>
      </div>
    </div>
  </div>
</div> 