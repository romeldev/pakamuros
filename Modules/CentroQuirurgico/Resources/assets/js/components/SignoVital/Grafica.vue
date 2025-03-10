<template>
    <div style="margin-top: -2px;">
        <v-btn rounded class="ml-1" x-small color="error" @click="open()">
            <v-icon small>mdi-clipboard-text-clock</v-icon>&nbsp;GRÁFICA
        </v-btn>
        <v-dialog v-model="dialog" width="1200" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card :loading="loading">
                <v-card-title>
                    <v-icon left v-if="icon">{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small absolute right color="error" style="right: 20px;top: 16px;" @click="closeForm()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-progress-linear v-if="loading" indeterminate></v-progress-linear>
                    
                    <div v-if="filteredData">
                        <!-- Primera gráfica: Ud, Temp, Pulso, Presion -->
                        <div class="grafica-container">
                            <h3>Gráfica 1: Ud, Temp, Pulso, Presion</h3>
                            <canvas ref="grafica1"></canvas>
                            <div class="legend">
                                <div v-for="(key, index) in Object.keys(filteredData).filter(k => ['Ud', 'Temp', 'Pulso', 'Presion'].includes(k))" :key="key" class="legend-item">
                                    <span class="legend-color" :style="{ backgroundColor: colores[index] }"></span>
                                    <span>{{ key }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Segunda gráfica: Sato2, Fc, Fr, Pab -->
                        <div class="grafica-container">
                            <h3>Gráfica 2: Sato2, Fc, Fr, Pab</h3>
                            <canvas ref="grafica2"></canvas>
                            <div class="legend">
                                <div v-for="(key, index) in Object.keys(filteredData).filter(k => ['Sato2', 'Fc', 'Fr', 'Pab'].includes(k))" :key="key" class="legend-item">
                                    <span class="legend-color" :style="{ backgroundColor: colores[index] }"></span>
                                    <span>{{ key }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tercera gráfica: Ekg, Pam, Co2, Pvc, Biss -->
                        <div class="grafica-container">
                            <h3>Gráfica 3: Ekg, Pam, Co2, Pvc, Biss</h3>
                            <canvas ref="grafica3"></canvas>
                            <div class="legend">
                                <div v-for="(key, index) in Object.keys(filteredData).filter(k => ['Ekg', 'Pam', 'Co2', 'Pvc', 'Biss'].includes(k))" :key="key" class="legend-item">
                                    <span class="legend-color" :style="{ backgroundColor: colores[index] }"></span>
                                    <span>{{ key }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
    },
    data() {
        return {
            icon: 'mdi-ruler',
            title: 'GRÁFICA',
            dialog: false,
            loading: false,
            apiResource: '/cqx/grafica',
            groupedData: {},
            filteredData: {}, // Datos filtrados para graficar
            colores: [
                '#0c71d6', '#d60c0c', '#0cd64a', '#d6b50c', '#8e44ad',
                '#16a085', '#f39c12', '#c0392b', '#2980b9', '#27ae60'
            ], // Colores para cada serie
        };
    },
    computed: {
        paciente() {
            return this.Atencion.Paciente;
        },
    },
    methods: {
        open() {
            this.dialog = true;
            this.loadHistorialData();
        },

        closeForm() {
            this.dialog = false;
        },

        async loadHistorialData() {
            this.loading = true;
            try {
                const response = await axios.get(`/cqx/grafica/${this.IdAtencion}`);
                this.groupedData = response.data;

                // Filtrar y procesar los datos
                this.filtrarDatos();
                
                // Esperar a que Vue actualice el DOM antes de dibujar la gráfica
                this.$nextTick(() => {
                    this.dibujarGrafica1();
                    this.dibujarGrafica2();
                    this.dibujarGrafica3();
                });

            } catch (error) {
                console.error('Error al obtener el historial:', error);
            } finally {
                this.loading = false;
            }
        },

        filtrarDatos() {
            // Seleccionar solo los campos específicos
            const campos = [
                'Ud', 'Temp', 'Pulso', 'Presion', 'Sato2', 'Fc', 'Fr',
                'Pab', 'Ekg', 'Pam', 'Co2', 'Pvc', 'Biss'
            ];
            this.filteredData = {};

            campos.forEach(campo => {
                if (this.groupedData[campo]) {
                    // Convertir los valores a números y filtrar los no válidos
                    this.filteredData[campo] = this.groupedData[campo]
                        .map(valor => parseFloat(valor))
                        .filter(valor => !isNaN(valor)); // Eliminar valores no numéricos
                }
            });

            console.log('Datos filtrados:', this.filteredData);
        },

        dibujarGrafica1() {
            this.dibujarGrafica('grafica1', ['Ud', 'Temp', 'Pulso', 'Presion']);
        },

        dibujarGrafica2() {
            this.dibujarGrafica('grafica2', ['Sato2', 'Fc', 'Fr', 'Pab']);
        },

        dibujarGrafica3() {
            this.dibujarGrafica('grafica3', ['Ekg', 'Pam', 'Co2', 'Pvc', 'Biss']);
        },

        dibujarGrafica(ref, campos) {
            if (!this.$refs[ref]) return;
            
            const canvas = this.$refs[ref];
            const ctx = canvas.getContext("2d");

            // Configurar dimensiones del canvas
            canvas.width = 800;
            canvas.height = 400;

            // Limpiar el canvas antes de dibujar
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const keys = Object.keys(this.filteredData).filter(k => campos.includes(k));
            if (keys.length === 0) return;

            // Calcular el valor máximo y mínimo de todas las series
            const allValues = keys.flatMap(key => this.filteredData[key]);
            const maxValor = Math.max(...allValues);
            const minValor = Math.min(...allValues);

            const padding = 40;
            const width = canvas.width - padding * 2;
            const height = canvas.height - padding * 2;
            const stepX = width / (this.filteredData[keys[0]].length - 1);
            const scaleY = height / (maxValor - minValor + 1); // Evitar división por 0

            // Dibujar ejes
            ctx.strokeStyle = "#ccc";
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(padding, padding);
            ctx.lineTo(padding, canvas.height - padding);
            ctx.lineTo(canvas.width - padding, canvas.height - padding);
            ctx.stroke();

            // Dibujar cada serie de datos
            keys.forEach((key, index) => {
                const valores = this.filteredData[key];
                const color = this.colores[index % this.colores.length]; // Usar colores cíclicamente

                // Dibujar línea de la gráfica
                ctx.beginPath();
                ctx.strokeStyle = color;
                ctx.lineWidth = 2;

                valores.forEach((valor, i) => {
                    const x = padding + i * stepX;
                    const y = canvas.height - padding - (valor - minValor) * scaleY;
                    
                    if (i === 0) {
                        ctx.moveTo(x, y);
                    } else {
                        ctx.lineTo(x, y);
                    }
                });

                ctx.stroke();

                // Dibujar puntos y etiquetas en la gráfica
                ctx.fillStyle = color;
                ctx.font = "14px Arial";
                ctx.textAlign = "center";

                valores.forEach((valor, i) => {
                    const x = padding + i * stepX;
                    const y = canvas.height - padding - (valor - minValor) * scaleY;

                    // Dibujar el punto
                    ctx.beginPath();
                    ctx.arc(x, y, 5, 0, Math.PI * 2);
                    ctx.fill();

                    // Mostrar el valor encima del punto
                    ctx.fillStyle = "#000"; // Color negro para el texto
                    ctx.fillText(valor, x, y - 10);
                    ctx.fillStyle = color; // Restaurar el color del punto
                });
            });
        }
    }
};
</script>

<style scoped>
/* Estilos para la leyenda */
.legend {
    display: flex;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
}

.legend-item {
    display: flex;
    align-items: center;
    margin-right: 20px;
}

.legend-color {
    width: 16px;
    height: 16px;
    margin-right: 8px;
    border-radius: 50%;
}

.grafica-container {
    margin-bottom: 40px;
}

.grafica-container h3 {
    text-align: center;
    margin-bottom: 10px;
}
</style>