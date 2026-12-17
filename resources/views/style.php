<?php
/* public/css/main.css */
.goal-card {
  transition: all 0.3s ease;
}

.goal-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.sidebar {
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  z-index: 100;
  padding: 48px 0 0;
  box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
}

/* Animation for progress bars */
.progress-bar {
  transition: width 1s ease-in-out;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .sidebar {
    position: static;
    height: auto;
    padding: 0;
  }
}
?>