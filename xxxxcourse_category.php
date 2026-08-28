<?php
require 'include/db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Courses Catalog</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="css/main.css">
</head>
<body class="bg-light">

    <!-- Preloader Start -->
    <div id="preloader">
        <div class="spinner"></div>
    </div>
    <!-- Preloader End -->



<?php require "include/header1.php"; ?>


<div class="container py-4">

  <h1 class="mb-4">Courses Catalog</h1>

  <div class="row g-2 mb-3">
    <div class="col-12 col-md-4">
      <input type="text" id="searchBox" class="form-control" placeholder="Search course titles...">
    </div>
    <div class="col-12 col-md-8 d-flex justify-content-end" id="resultsCount"></div>
  </div>

  <div id="coursesContainer" class="row g-4"></div>

  <nav class="mt-4">
    <ul id="paginationControls" class="pagination justify-content-center"></ul>
  </nav>

  <!--add-ons-whatssaapp-->

<a href="https://wa.me/254722527682" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!--add-ons-whatssaapp-->

<!-- footer -->
<div></div>
<?php require "include/footer.php"; ?>


</div>
 <!-- Load jQuery first -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const perPage = 8;
let allCourses = []; // cache for search
let currentPage = 1;
let totalPages = 1;

function buildCard(course){
  return `
  <div class="col-12 col-md-6 col-lg-3">
    <div class="card course-card h-100" data-title="\${course.title.toLowerCase()}">
      <img src="\${course.thumbnail}" loading="lazy" class="card-img-top" alt="\${course.title}">
      <div class="card-body d-flex flex-column">
        <h6 class="card-title">\${course.title}</h6>
        <p class="small text-muted mb-2">🌍 \${course.category_name}</p>
        <ul class="list-unstyled small mb-4">
          <li>⏱ \${course.hours} hours</li>
          \${course.certification ? '<li>📜 With certification</li>' : ''}
          <li>🔍 \${course.language}</li>
        </ul>
        <a href="#" class="btn btn-primary mt-auto">View course</a>
      </div>
    </div>
  </div>`;
}

function renderCourses(){
  const container=document.getElementById('coursesContainer');
  const term=document.getElementById('searchBox').value.toLowerCase();
  container.innerHTML = allCourses
    .filter(c=>c.title.toLowerCase().includes(term))
    .map(buildCard).join('');
  document.getElementById('resultsCount').textContent =
    `${container.children.length} course${container.children.length!==1?'s':''} shown`;
}

function loadCourses(page=1){
  fetch(`fetch_courses.php?page=${page}`)
    .then(r=>r.json())
    .then(({courses,currentPage:cp,perPage,total})=>{
      allCourses=courses;
      currentPage=cp;
      totalPages=Math.ceil(total/perPage);
      renderCourses();
      renderPagination();
    });
}

function renderPagination(){
  const pag=document.getElementById('paginationControls');
  pag.innerHTML='';
  for(let i=1;i<=totalPages;i++){
    const li=document.createElement('li');
    li.className='page-item'+(i===currentPage?' active':'');
    li.innerHTML=`<button class="page-link">${i}</button>`;
    li.querySelector('button').addEventListener('click',()=>loadCourses(i));
    pag.appendChild(li);
  }
}

// search input
document.addEventListener('DOMContentLoaded',()=>{
  document.getElementById('searchBox').addEventListener('input',renderCourses);
  loadCourses();
});

// IntersectionObserver fallback for lazy loading (for older browsers)
document.addEventListener('DOMContentLoaded',()=>{
  if('loading' in HTMLImageElement.prototype)return;
  const imgs=document.querySelectorAll('img[loading="lazy"]');
  const obs=new IntersectionObserver(entries=>{
    entries.forEach(e=>{
      if(e.isIntersecting){
        e.target.src=e.target.getAttribute('src');
        obs.unobserve(e.target);
      }
    });
  });
  imgs.forEach(img=>obs.observe(img));
});
</script>
</body>
</html>
