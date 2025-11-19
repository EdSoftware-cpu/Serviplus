<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acceso al Sistema</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!-- Font Awesome para el ícono -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
  </head>

  <body>
    <section class="h-100" style="
  background-image: url('../assets/imagenes/serviplus login fondo.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
">
      <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
          <div class="col col-xl-10">
            <div class="card" style="border-radius: 1rem;">
              <div class="row g-0">
                <!-- Imagen lateral -->
                <div class="col-md-6 col-lg-5 d-none d-md-block">
                  <img
                    src="../assets/imagenes/imaen loin serviplus.png"
                    alt="login form"
                    class="img-fluid"
                    style="border-radius: 1rem 0 0 1rem;"
                  />
                </div>

                <!-- Formulario -->
                <div class="col-md-6 col-lg-7 d-flex align-items-center">
                  <div class="card-body p-4 p-lg-5 text-black">
                    <form
                      action="../Controllers/loginController.php"
                      method="post"
                    >
                      <div class="d-flex align-items-center mb-3 pb-1">
                        <i class="fas fa-cubes fa-2x me-3" style="color: #008000;"></i>
                        <span class="h1 fw-bold mb-0">ServiPlus S.A.</span>
                      </div>

                      <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">
                        Inicia sesión en tu cuenta
                      </h5>

                      <div class="form-outline mb-4">
                        <label class="form-label" for="documento">Número de Documento</label>
                        <input
                          type="number"
                          id="documento"
                          name="documento"
                          class="form-control form-control-lg"
                          required
                        />
                      </div>

                      <div class="form-outline mb-4">
                        <label class="form-label" for="password">Contraseña</label>
                        <input
                          type="password"
                          id="password"
                          name="password"
                          class="form-control form-control-lg"
                          required
                        />
                      </div>

                      <div class="pt-1 mb-4">
                        <button
                          class="btn btn-success btn-lg btn-block w-100"
                          type="submit"
                        >
                          Ingresar
                        </button>
                      </div>

                      <a class="small text-muted" href="#!">¿Olvidaste tu contraseña?</a>
                      <p class="mb-5 pb-lg-2" style="color: #393f81;">
                        ¿No tienes una cuenta?
                        <a href="#!" style="color: #007bff;">Regístrate aquí</a>
                      </p>
                      <a href="#!" class="small text-muted">Términos de uso</a>
                      <a href="#!" class="small text-muted ms-2">Política de privacidad</a>
                    </form>
                  </div>
                </div>
                <!-- Fin formulario -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
