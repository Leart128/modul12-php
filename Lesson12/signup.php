<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <section class="vh-100" style="background-color: #eee;">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Sign up</p>

                <form class="mx-1 mx-md-4">

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="text" id="form3Example1c" class="form-control" />
                      <label class="form-label" for="form3Example1c">Your Name</label>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="email" id="form3Example3c" class="form-control" />
                      <label class="form-label" for="form3Example3c">Your Email</label>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="password" id="form3Example4c" class="form-control" />
                      <label class="form-label" for="form3Example4c">Password</label>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-key fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="password" id="form3Example4cd" class="form-control" />
                      <label class="form-label" for="form3Example4cd">Repeat your password</label>
                    </div>
                  </div>

                  <div class="form-check d-flex justify-content-center mb-5">
                    <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3c" />
                    <label class="form-check-label" for="form2Example3">
                      I agree all statements in <a href="#!">Terms of service</a>
                    </label>
                  </div>

                  <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                    <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg">Register</button>
                  </div>

                </form>

              </div>
              <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">

                <img src="data:image/png;base64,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"
                  class="img-fluid" alt="Sample image">

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>