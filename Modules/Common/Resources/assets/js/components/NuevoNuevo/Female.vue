<!-- Female.vue -->
<template>
    <v-dialog
        v-model="isOpen"
        scrollable
        width="900"
        persistent
        :loading="form.busy"
        :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined>
            <v-card-title>
                <v-icon left color="#ff3e99">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()" color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
                <div>
                    <svg :width="width" :height="height" viewBox="0 0 500 300" xmlns="http://www.w3.org/2000/svg">
                    <!-- Ejes -->
                    <line x1="50" y1="250" x2="450" y2="250" stroke="black" /> <!-- Eje X -->
                    <line x1="50" y1="250" x2="50" y2="50" stroke="black" /> <!-- Eje Y -->

                    <!-- Etiquetas del Eje X (Categorías) -->
                    <text v-for="(label, index) in labels" :key="index" :x="xPos(index)" y="270" text-anchor="middle">
                        {{ label }}
                    </text>

                    <!-- Línea del gráfico -->
                    <polyline
                        :points="points"
                        fill="none"
                        stroke="#42A5F5"
                        stroke-width="2"
                    />

                    <!-- Puntos del gráfico -->
                    <circle
                        v-for="(point, index) in data"
                        :key="index"
                        :cx="xPos(index)"
                        :cy="yPos(point)"
                        r="5"
                        fill="#42A5F5"
                        @mouseover="showValue(index, point, $event)"
                        @mouseout="hideValue"
                    />

                    <!-- Texto para mostrar el valor -->
                    <text v-if="hoveredValue !== null" :x="hoveredX" :y="hoveredY" fill="black" font-size="12">
                        {{ hoveredValue }}
                    </text>

                    </svg>
                </div>
        </v-card>

    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-gender-female',
            title: 'Estadisticas Femeninas',
            apiResource: '/common/nuevonuevo',
            saving: false,
            loading: false,
            isOpen: false, // Estado del diálogo

            form: new Form({
                IdNumDocumento: null,
                IdCaja: null,

            }),
            loadingMeta: false,
            loadedMeta: false,


            labels: ['Bebe', 'Niño', 'Adolescente', 'Joven', 'Adulto', 'Adulto mayor'], // Categorías
            data: [120, 150, 180, 130, 200, 170], // Datos correspondientes a las categorías
            width: 500,
            height: 300,
            maxDataValue: 200, // Valor máximo de los datos para escalar el gráfico
            hoveredValue: null, // Valor actual cuando se pasa el ratón
            hoveredX: 0, // Posición X del valor
            hoveredY: 0, // Posición Y del valor


        }
    },
    computed: {
        points() {
        return this.data
            .map((point, index) => `${this.xPos(index)},${this.yPos(point)}`)
            .join(' ');
        },
    },
    methods: {
        open() {
            this.isOpen = true; // Abre el diálogo
        },
        close() {
            this.isOpen = false; // Cierra el diálogo
        },
        xPos(index) {
            const spacing = 80; // Espacio entre puntos en el eje X
            return 50 + index * spacing;
        },
        yPos(value) {
            const scaledValue = (value / this.maxDataValue) * 200; // Escalar el valor al tamaño del gráfico
            return 250 - scaledValue; // Invertir el eje Y para que 0 esté en la parte inferior
        },
        showValue(index, value, event) {
            this.hoveredValue = value; // Muestra el valor correspondiente
            this.hoveredX = this.xPos(index); // Establece la posición X del texto
            this.hoveredY = this.yPos(value) - 10; // Coloca el texto un poco por encima del punto
        },
        hideValue() {
            this.hoveredValue = null; // Oculta el valor cuando el ratón se aleja
        },
    }
}
</script>
