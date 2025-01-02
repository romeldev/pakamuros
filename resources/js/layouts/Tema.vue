<template>
        <!-- Canvas para la nieve -->
        <div class="snow-container">
          <canvas ref="snowCanvas" class="snow-canvas"></canvas>
        </div>
  </template>

  <script>
  export default {
    props: {
    snowflakeCount: {
        type: Number,
        default: 70, // Valor predeterminado si no se pasa la prop
        },
    snowflakeSpeed: {
        type: Number,
        default: 1.2, // Velocidad por defecto de los copos de nieve
    },
    },
    mounted() {
      this.initSnow();
      window.addEventListener("resize", this.resizeCanvas);
    },
    beforeDestroy() {
      window.removeEventListener("resize", this.resizeCanvas);
    },
    methods: {
      initSnow() {
        const canvas = this.$refs.snowCanvas;
        const ctx = canvas.getContext("2d");

        // Ajustar tamaño inicial del canvas
        canvas.width = canvas.parentElement.offsetWidth;
        canvas.height = canvas.parentElement.offsetHeight;

        // Crear copos de nieve
        const snowflakes = Array.from({ length: this.snowflakeCount }).map(() => ({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            size: Math.random() * 25 + 10, // Tamaño aleatorio entre
            speed: Math.random() * this.snowflakeSpeed + 0.6, // Velocidad aleatoria
        }));

        // Dibujar y animar los copos
        const draw = () => {
          ctx.clearRect(0, 0, canvas.width, canvas.height);

          snowflakes.forEach((flake) => {
            ctx.font = `${flake.size}px Arial`;
            ctx.fillStyle = "#aaf3f7"; // Color del copo de nieve ☃ ⚑
            ctx.textAlign = "center";
            ctx.fillText("❆", flake.x, flake.y);

            // Animar el copo
            flake.y += flake.speed; // Mover hacia abajo
            if (flake.y > canvas.height) flake.y = 0; // Reiniciar arriba
          });

          requestAnimationFrame(draw);
        };

        draw();
      },
      resizeCanvas() {
        const canvas = this.$refs.snowCanvas;
        canvas.width = canvas.parentElement.offsetWidth;
        canvas.height = canvas.parentElement.offsetHeight;
      },
    },
  };
  </script>

  <style scoped>
  .snow-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1; /* Asegura que la nieve esté en el fondo */
    pointer-events: none; /* Para que no interfiera con clics y otros eventos */
  }

  .snow-canvas {
    width: 100%;
    height: 100%;
  }
  </style>
