<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Bootstrap</title>
    
    <!-- bootstrap  cdn -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">"
    <link rel="stylesheet" href="style.css" />
  </head>
  <head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
  </head>
  
  <body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="icons/my_logo.png" alt="Bootstrap" width="90" height="100">
      </a>
    </div>
  </nav>

  <header>
    
    <nav class="navbar container navbar-expand-lg navbar-light bg-light ">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Home</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#">Skills</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#">About</a>
            </li>

          <form class="d-flex " role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>

          <li class="download-res" >
            <a href="images/Resume.pdf"><button type="button" class="btn btn-danger"> Resume <i class="fa-solid fa-download"></i> </button>  
              
            </a>
          </li>

        </div>
      </div>
    </nav>

  </header>
  
  <section class="mt-3 p-5">
    <div class="row justify-content-around align-items-center">
      <div class="col-lg-4 col-sm-3 col-md-4 ">
       <h1>HI</h1>
       <h1>I'M SAKIB</h1>
       <p>WEB Developer || React developer || Programmer </p>
       <p>I am an enthusiastic JavaScript developer with knowing some framework for the frontend and the backend. I know Basic PHP and MySQL but basically a MERN developer.</p>
       <div class="mt-2 mb-3 d-flex align-items-center">
        <i class="fa-brands fa-github  mx-1 fa-3x"></i>
        <i class="fa-brands fa-linkedin  mx-1 fa-3x"></i>
        <i class="fa-brands fa-youtube mx-1 fa-3x"></i>
         <a href="images/Resume.pdf">
          <button type="button" class="btn btn-danger"> Resume 
          <i class="fa-solid fa-download"></i> 
          </button>       
         </a>
       </div>
      </div>
    <div class=" col-lg-3 col-sm-4 col-md-4 ">
      <img width="500" class="img-fluid mw-75%"src="images/Sakib.jpg" alt="Myphoto" />
    </div>
    </div>


  <section class="skill-details container my-5">
    <div class="row">
        <div class="col-12 col-md-6 col-sm-4">
            <div class="px-4">
                <div>
                    <h3 class="title">Expertise:</h3>
                </div>
                <div>
                  <button type="button" class="btn btn-secondary">React.js</button>
                  <button type="button" class="btn btn-secondary">JavaScript</button>
                  <button type="button" class="btn btn-secondary">HTML</button>
                  <button type="button" class="btn btn-secondary">CSS</button>
                  <button type="button" class="btn btn-secondary">Bootstrap</button>
                </div>
            </div>
            <div class="px-4">
                <div>
                    <h3 class="title">Comfortable:</h3>
                </div>
                <div>
                  <button type="button" class="btn btn-secondary">SQL</button>
                  <button type="button" class="btn btn-secondary">Express.js</button>
                  <button type="button" class="btn btn-secondary">Redux</button>
                </div>
            </div>
            <div class="px-4">
                <div>
                    <h3 class="title">Familiar:</h3>
                </div>
                <div>
                  <button type="button" class="btn btn-secondary">C++</button>
                  <button type="button" class="btn btn-secondary">Python</button>
                  <button type="button" class="btn btn-secondary">Springboot</button>
                  <button type="button" class="btn btn-secondary">Networking</button>
            
                </div>
            </div>
            <div class="px-4">
                <div>
                    <h3 class="title">Tools:</h3>
                </div>
                <div>
                  <button type="button" class="btn btn-secondary">Vs code</button>
                  <button type="button" class="btn btn-secondary">Jira</button>
                  <button type="button" class="btn btn-secondary">Trello</button>
                  <button type="button" class="btn btn-secondary">Git</button>
                </div>
            </div>
        </div>
        <div class="education col-md-6 col-sm-6 m-auto d-flex flex-wrap justify-content-center">
            <div class="edu-title text-center">
                <h1 style="color:blue; align-items:center;">My Education</h1>
            </div>
            <div class="text-center">
                <h5>B.Sc in SWE</h5>
                <h5>Daffodil International University,Savar</h5>
                <p class="text-center">2023-2027</p>
            </div>
        </div>
    </div>
  </section>

    
    <!--contact-us-container-->
    <section class="contact-us-container">
      <h1 class="text-center">Contact With Me</h1>
      <div class=" container d-flex justify-content-center align-items-center ">
        <div class="form-container w-50 col-12 col-md-8 col-lg-6 p-4">
          
          <form action="submit.php" method="POST">
          <div class="mb-3">
          <input type="text" class="form-control" id="name" name="name" placeholder="please type your name" required>
          </div>

          <div class="mb-3">
          <input type="email" class="form-control" id="email" name="email" placeholder="please type your Email" required>
          </div>

          <div class="mb-3">
          <textarea class="form-control" id="Textarea" name="Textarea" rows="3" placeholder="Type your message" required></textarea>
          </div>

          <div class="mb-2 d-flex justify-content-center">
          <button type="submit" class="btn btn-primary">Send</button>
          </div>
          </form>

  
        </div>

      </div>

    
  
  
  <footer class="bg-white text-dark p-5 d-flex justify-content-center">
    <div class="container">
      <div class="d-flex flex-column align-items-center">
        <p> Copywrite @Sakib 2024</p> 
        <p> Dhaka,Bangladesh</p>
      </div>
       <div class="d-flex justify-content-center align-items-center">
        <i class="fa-brands fa-github  mx-1 fa-3x"></i>
        <i class="fa-brands fa-linkedin  mx-1 fa-3x"></i>
        <i class="fa-brands fa-youtube mx-1 fa-3x"></i>
       </div>
    </div>
  </footer>
  


  <div>
    <!-- <script src="bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script> -->

    <!--<script src="bootstrap-5.3.3-dist/js/bootstrap.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </div>

</body>
</html>  