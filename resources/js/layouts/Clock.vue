<template>
      <div class="clock-container">
    <div class="clock">{{ time }}</div>
  </div>
  </template>

<script>
    export default {
        data() {
            return {
            time: this.getCurrentTime(),
            };
        },
        methods: {
            getCurrentTime() {
            const now = new Date();
            // Formato de 24 horas
            return now.toLocaleTimeString('es-ES', { hour12: false });
            },
            updateTime() {
            this.time = this.getCurrentTime();
            },
        },
        mounted() {
            this.timer = setInterval(this.updateTime, 1000);
        },
        beforeDestroy() {
            clearInterval(this.timer);
        },
    };
</script>

 <style scoped>
    .clock-container {
        display: flex;
        justify-content: center; /* Centra horizontalmente */
        align-items: center;    /* Centra verticalmente */        /* Ocupa el 100% de la altura de la ventana */
    }
    .clock {
        font-size: 30px;        /* Tamaño de fuente más grande para el reloj */
        font-weight: bold;
        padding: 2px;          /* Espaciado interno */
        border-radius: 10px;    /* Bordes redondeados */
    }
</style>
