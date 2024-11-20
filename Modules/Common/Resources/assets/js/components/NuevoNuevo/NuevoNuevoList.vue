<template>
    <v-container fluid>
        <v-row justify="center" align="center" class="ma-0">
            <v-col>
                <v-card width="400" height="215" loading outlined color="success">
                    <v-card-title class="white--text">
                            <v-icon left class="white--text">mdi-account-injury</v-icon>
                            Atenciones: {{ atenciones.total_atenciones }}
                            <v-spacer></v-spacer>
                    </v-card-title>
                    <v-card-text>
                        <v-row>
                            <v-col cols="5" class="mt-n2">
                                Anulado: {{ atenciones.total_anulado }}
                            </v-col>
                            <v-col cols="7" class="mt-n2">

                                <v-progress-linear
                                    :value="getPercentage('total_anulado')"
                                    color="red"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar"
                                ></v-progress-linear>
                            </v-col>
                        </v-row>
                        <v-row>
                            <v-col cols="5" class="mt-n2">
                                Registrado: {{ atenciones.total_registrado }}
                            </v-col>
                            <v-col cols="7" class="mt-n2">

                                <v-progress-linear
                                    :value="getPercentage('total_registrado')"
                                    color="primary"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar"
                                ></v-progress-linear>
                            </v-col>
                        </v-row>
                        <v-row>
                            <v-col cols="5" class="mt-n2">
                                Cerrado: {{ atenciones.total_cerrado }}
                            </v-col>
                            <v-col cols="7" class="mt-n2">

                                <v-progress-linear
                                    :value="getPercentage('total_cerrado')"
                                    color="blue-grey"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar"
                                ></v-progress-linear>
                            </v-col>
                        </v-row>
                        <v-row>
                            <v-col cols="5" class="mt-n2">
                                Ausente: {{ atenciones.total_ausente }}
                            </v-col>
                            <v-col cols="7" class="mt-n2">

                                <v-progress-linear
                                    :value="getPercentage('total_ausente')"
                                    color="orange"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar"
                                ></v-progress-linear>
                            </v-col>
                        </v-row>
                        <v-spacer></v-spacer>
                    </v-card-text>

                </v-card>
            </v-col>
            <v-col>
                <v-card width="400" height="215" loading outlined color="#F5BD69">
                    <v-card-title class="white--text">
                            <v-icon left class="white--text">mdi-account-group</v-icon>
                            Pacientes: {{ pacientes.total_pacientes }}
                            <v-spacer></v-spacer>
                    </v-card-title>
                    <v-card-text>
                        <v-row>
                            <v-col cols="6" class="d-flex flex-column justify-center align-center">
                                <v-icon color="#ff3e99" :size="64" class="mb-2" @click="openFemaleDialog" center>mdi-gender-female</v-icon>
                                <Female ref="femaleDialog" />
                                <v-progress-linear
                                    :value="getPercentageHM('total_M')"
                                    color="#ff3e99"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar mb-2"
                                ></v-progress-linear>
                                <div>{{ pacientes.total_M }}</div>
                            </v-col>

                            <v-col cols="6" class="d-flex flex-column justify-center align-center">
                                <v-icon color="blue" :size="64" class="mb-2" center>mdi-gender-male</v-icon>
                                <v-progress-linear
                                    :value="getPercentageHM('total_H')"
                                    color="primary"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar mb-2"
                                ></v-progress-linear>
                                <div>{{ pacientes.total_H }}</div>
                            </v-col>
                        </v-row>
                    </v-card-text>

                </v-card>
            </v-col>
            <v-col>
                <v-card width="400" height="215" loading outlined color="cyan">
                    <v-card-title class="white--text">
                            <v-icon left class="white--text">mdi-bed-outline</v-icon>
                            Camas: {{ camas.total_camas }}
                    </v-card-title>
                    <v-card-text>
                        <v-row>
                            <v-col cols="4" class="d-flex flex-column justify-center align-center">
                                <strong>Disponibles</strong>
                                <v-icon color="success" :size="60" class="mb-2" center>mdi-bed-empty</v-icon>
                                <v-progress-linear
                                    :value="getPercentageCamas('total_disponible')"
                                    color="success"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar mb-2"
                                ></v-progress-linear>
                                <div>{{ camas.total_disponible }}</div>
                            </v-col>

                            <v-col cols="4" class="d-flex flex-column justify-center align-center">
                                <strong>Reservadas</strong>
                                <v-icon color="orange" :size="60" class="mb-2" center>mdi-bed-clock</v-icon>
                                <v-progress-linear
                                    :value="getPercentageCamas('total_reservada')"
                                    color="orange"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar mb-2"
                                ></v-progress-linear>
                                <div>{{ camas.total_reservada }}</div>
                            </v-col>

                            <v-col cols="4" class="d-flex flex-column justify-center align-center">
                                <strong>Ocupadas</strong>
                                <v-icon color="red" :size="60" class="mb-2" center>mdi-bed</v-icon>
                                <v-progress-linear
                                    :value="getPercentageCamas('total_ocupada')"
                                    color="red"
                                    height="15"
                                    rounded
                                    outlined
                                    class="rotate-bar mb-2"
                                ></v-progress-linear>
                                <div>{{ camas.total_ocupada }}</div>
                            </v-col>
                        </v-row>
                    </v-card-text>

                </v-card>
            </v-col>
        </v-row>
    </v-container>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Female from './Female.vue';

export default {
    components: {
        Female
    },
    methods: {
        openFemaleDialog() {
            this.$refs.femaleDialog.open(); // Llama al método open() del componente Female
        }
    },
  setup() {
    const atenciones = ref({});
    const pacientes = ref({}); // Nueva referencia para pacientes
    const camas = ref({});
    const totalAtenciones = ref(0);
    const totalPacientes = ref(0);
    const totalCamas = ref(0);

    const obtenerEstadisticas = async () => {
      try {
        const response = await axios.get('/common/nuevonuevo'); // Ajusta la URL según sea necesario
        atenciones.value = response.data.atenciones; // Asigna los datos de atenciones
        pacientes.value = response.data.pacientes; // Asigna los datos de pacientes
        camas.value = response.data.camas;
        totalAtenciones.value = atenciones.value.total_atenciones; // Total de atenciones
        totalPacientes.value = pacientes.value.total_pacientes; // Total de pacientes
        totalCamas.value = camas.value.total_camas;
      } catch (error) {
        console.error(error);
      }
    };

    const getPercentage = (tipo) => {
      return (atenciones.value[tipo] / totalAtenciones.value) * 100;
    };
    const getPercentageHM = (tipo) => {
      return (pacientes.value[tipo] / totalPacientes.value) * 100;
    };
    const getPercentageCamas = (tipo) => {
      return (camas.value[tipo] / totalCamas.value) * 100;
    };

    onMounted(() => {
      obtenerEstadisticas(); // Llama a la función al montar el componente
    });

    return { atenciones, pacientes, camas, totalAtenciones, totalPacientes, totalCamas, getPercentage, getPercentageHM, getPercentageCamas };
  },
};
</script>

<!-- <style>
    .rotate-bar {
    /*transform: rotate(-90deg);  Gira la barra 90 grados a la izquierda */
    transform-origin: center; /* Mantiene el origen de rotación en la parte izquierda */
    width: 20px; /* Ancho de la barra (equivalente a la altura de la barra en horizontal) */
    height: 120px; /* Ajusta la altura para la longitud de la barra */
    }
</style> -->
