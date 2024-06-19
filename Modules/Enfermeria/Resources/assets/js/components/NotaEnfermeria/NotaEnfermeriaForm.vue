<template>
    <v-dialog v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-text-field label="Fecha" type="date" v-model="form.FechaApertura" :min="today" :max="today"
                            @change="validofecha()" style="background-color: white; margin-right: 20px;">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field label="Hora" type="time" v-model="form.HoraApertura" @change="validohora()"
                            style="background-color: white;">
                        </v-text-field>
                    </v-col>
                    <v-row>
                        <v-col cols="12">
                            <div class="message-box elevation-5" style=" color: white;">
                                <div class="message-content elevation-5" style="text-align: center; background: linear-gradient(to right, #FFD1DC, #FFF5F7); color: #4B4B4B;">
                                    <!-- {{ form.ApellidosNombres }}  -->
                                    <!-- ¿{{ contenido }} <strong>{{ paciente }}?</strong> -->
                                    <span class="content-text">¿{{ contenido }}</span> <strong class="patient-text">{{ paciente }}</strong>?
                                </div>
                            </div>
                        </v-col>
                    </v-row>
                    <v-row v-if="action == 'cerrarnota'" >
                        <v-col cols="12" >
                            <div  class="message-box elevation-5" style=" width: 70%; max-width: 600px; margin: auto; padding: 50px; background: linear-gradient(to right, #FFD1DC, #FFF5F7);">
                                <div class="message-content elevation-5" style="text-align: center; margin-bottom: 10px;   width: 140%; max-width: 600px; ">
                                  Ingresar <strong>LICENCIADA(O)</strong> que releva.
                                </div>
                                <v-col cols="12" sm="16" class="text-center elevation-5" >
                                    <v-autocomplete dense outlined clearable :items="meta.enfermeros"
                                        label="Licenciado(a)" v-model="form.IdMedico" hide-details="auto"
                                        :error="form.errors.has('IdMedico')"
                                        :error-messages="form.errors.get('IdMedico')"
                                        v-if="action == 'cerrarnota'" ></v-autocomplete>
                                </v-col>
                            </div>
                        </v-col>
                    </v-row>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                    :disabled="loadingForm">
                    <v-icon left>fa-lock-open</v-icon>
                    ABRIR</v-btn>

                <v-btn color="warning" @click="onSubmit()" v-if="action == 'cerrarnota'" :loading="saving"
                    :disabled="loadingForm">
                    <v-icon left>fa-lock</v-icon>
                    CERRAR</v-btn>

                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                    :disabled="loadingForm">
                    <v-icon left>fa-lock-open</v-icon>
                    ELIMINAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
<script>

import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--lighte',
            // idnota: '',
            paciente: '',
            title: '',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta:false,
            apiResource: '/enfermeria/notas-enfermeria',
            contenido: '',
            today: this.getTodayDate(),
            form: new Form({
                FechaApertura: this.getTodayDate(),
                FechaCierre: null,
                IdResponsable: null,
                IdNota: null,
                IdAtencion: null,
                IdMedico: null,
                // HoraApertura: null,
                HoraApertura: this.obtenghoraactual(),
            }),
            meta: {
                enfermeros: [],
            },
            index: null,
            action: null,
        }
    },

    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        }),

        edadDias() {
            let tipoEdad = this.ingreso.IdTipoEdad
            let edad = this.isNull(this.ingreso.Edad) ? 0 : parseInt(this.ingreso.Edad)
            if (isNaN(edad)) edad = 0

            if (!this.isNull(tipoEdad)) {
                if (tipoEdad == 1) { //anios
                    return edad * 365
                }
                if (tipoEdad == 2) { //mes
                    return edad * 30
                }
                if (tipoEdad == 3) { //dias
                    return edad
                }
            }
            return 0
        },

        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
    },

    methods: {
        getTodayDate() {
            const today = new Date();
            const day = String(today.getDate()).padStart(2, '0');
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const year = today.getFullYear();
            return `${year}-${month}-${day}`;
        },
     
        getData() {
            this.$refs.dataTable.getRecords();
        },
        rangeStr(vn) {
            let range = this.rangeArr(vn)

            if (range.length > 0) {
                return '[' + range.join(' - ') + ' ]'
            }
            return ''
        },

        rangeArr(vn) {
            let range = []
            if (vn) {
                range = [
                    parseInt(vn.ValorNormalMinimo),
                    parseInt(vn.ValorNormalMaximo),
                ]
            }
            return range
        },

        convertirFecha(fecha) {
            const fechaObj = new Date(fecha);
            const año = fechaObj.getFullYear();
            const mes = ('0' + (fechaObj.getMonth() + 1)).slice(-2);
            const dia = ('0' + fechaObj.getDate()).slice(-2);
            return `${año}-${mes}-${dia}`;
        },

        async open({ action = 'create', item = null, index = null, mensaje = null }) {
            // console.log('Acciooooon:', action, ' Item:', item, ' index:', index, ' mensaje:', mensaje);
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            //  this.ingreso = ingreso
            this.contenido = mensaje
            this.obtengonombrepaciente(item.IdAtencion);   //obtener nombre paciente
             await this.getMeta()
           
            if (action === 'create') {
                this.idnota = item.IdNota
                this.form.IdAtencion = item.IdAtencion
                this.form.IdSignoVital = item.IdSignoVital
                this.FechaApertura = item.FechaApertura
                this.title = 'APERTURA - NOTA DE ENFERMERIA'
            }
            // if(!this.loadedMeta) await this.getMeta()

            else if (action === 'cerrarnota') {
                this.title = 'CIERRE - NOTA DE ENFERMERIA'
                this.idnota = item.IdNota
                this.FechaApertura = item.FechaCierre
            }
            else {
                //action eliminar
                this.idnota = item.IdNota
                this.title = 'ELIMINAR - NOTA DE ENFERMERIA'
                console.log("fecha", this.convertirFecha(item.FechaApertura))
                this.form.FechaApertura = this.convertirFecha(item.FechaApertura)
                if (item) {
                    this.form.fill(JSON.parse(JSON.stringify(item))); // Asegurarse de clonar el objeto si es necesario
                }
            }
        },

        async obtengonombrepaciente(id) {
            axios.get(`/enfermeria/get_nombre_paciente/${id}`).then(response => {
                let rpta = response.data[0].paciente
                let segundonombre = (rpta.SegundoNombre != null) ? rpta.SegundoNombre : '';
                let tercernombre = (rpta.TercerNombre != null) ? rpta.TercerNombre : '';
                let nombrepaciente = rpta.ApellidoPaterno + ' ' + rpta.ApellidoMaterno + ' ' + rpta.PrimerNombre + ' ' + segundonombre + ' ' + tercernombre
                console.log('nombrepaciente===>', nombrepaciente); // Puedes imprimir la respuesta del servidor en la consola
                this.paciente = nombrepaciente;
            })
                .catch(error => {
                    // Manejar errores en la solicitud
                    console.error('Error al eliminar detalle:', error);
                });
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdNota}`
                // console.log('method',method);
                // console.log("hola",this.action)
                // console.log("url",url)
                // return
                if (this.action == 'create') {
                    const { data } = await this.form.submit(method, url)
                    this.$toast('success', 'Nota del paciente registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
 
                  
                    this.close()
                } else if (this.action == 'cerrarnota') {
                    console.log('-===->', this.form)
                    // Verifica si IdMedico está presente
                    if (!this.form.IdMedico) {
                        this.$toast('error', 'Elegir Médico/Licenciado a cerrar la nota de enfermería');
                        return; // Detiene la ejecución si no se ha elegido IdMedico
                    }
                    this.saving = true;
                    try {
                        const response = await axios.get(`/enfermeria/notas-enfermeria/cerrar-nota/${this.idnota}/${this.form.FechaApertura}/${this.form.HoraApertura}/${this.form.IdMedico}`);
                        this.$toast('success', response.data.message);
                        this.$emit('submited', { action: this.action, item: response.data, index: this.index });
                        // Solo cierra el formulario si la llamada a la API es exitosa
                        this.close();
                    } catch (error) {
                        this.$toast('error', error.message);
                    } finally {
                        this.saving = false;
                    }
                } else if (this.action == 'delete') {
                    try {
                        await axios.get(`/enfermeria/notas-enfermeria/eliminar-nota/${this.idnota}`)
                            .then(response => {
                                this.$toast('success', response.data.message)
                                this.$emit('submited', { action: this.action, item: response.data, index: this.index })
                            })
                        this.close()
                    } catch (error) {
                        this.$toast('error', error.message)
                    } finally {
                        this.saving = false
                    }
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
        validofecha() {
            let fechaval = this.form.FechaApertura; //obtengo lo que escribo de la fecha
            if (fechaval != this.getTodayDate()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.FechaApertura = this.getTodayDate();
            };
        },
        obtenghoraactual() {
            let ahora = new Date();
            let horas = ahora.getHours();
            let minutos = ahora.getMinutes();
            if (horas < 10) {
                horas = '0' + horas;
            }
            if (minutos < 10) {
                minutos = '0' + minutos;
            }
            let horaActual = horas + ':' + minutos;
            return horaActual;
        },

        validohora() {
            let horaval = this.form.HoraApertura; //obtengo lo que escribo de la hora
            if (horaval != this.obtenghoraactual()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.HoraApertura = this.obtenghoraactual();
            };
        },
        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: 'getMetaEnfermeroForm',
                };
                const { data } = await this.form.get('/common', { params });
                if (data.enfermeros) {
                    this.meta.enfermeros = data.enfermeros;
                    // this.loadedMeta = true;
                } else {
                    console.error('Error fetching enfermeros:', data);
                    this.$toast('error', 'Error al obtener los meta datos');
                }
                // this.loadedMeta = true;
 
            } catch (error) {
                console.error(error.message);
                this.$toast('error', 'Error al obtener los meta datos');
            } finally {
                this.loadingMeta = false;
            }
        },
        async fnenegermeros() {
            let medicoId = this.form.IdMedico
            const params = { service: "getMetaEnfermeroForm", medicoId };
            const { data } = await this.form.get("/enfermeria/getMetaEnfermeroForm", { params });
            this.meta.enfermeros = data;
        },
    }
}
</script>
<style scoped>
.message-box {
    background-color: #f0f0f0;
    /* Example background color */
    border-radius: 10px;
    /* Rounded corners */
    padding: 20px;
    display: flex;
    /* Enable flexbox for positioning */
    flex-direction: column;
    /* Arrange content vertically */
    align-items: center;
    /* Center content horizontally */
    position: relative;
    /* For positioning the tip */
}

.message-content {
    font-size: 16px;
    line-height: 1.5;
    background-color: white;
    /* Set background color for contrast */
    padding: 15px;
    /* Add padding around the text */
    border-radius: 8px;
    /* Rounded corners for the content area */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    /* Subtle shadow */
}

.message-box::after {
    content: '';
    position: absolute;
    /* Adjust position based on desired corner */
    bottom: -20px;
    /* Bottom-right corner */
    right: -20px;
    /* Right-bottom corner */
    width: 30px;
    /* Width of the tip */
    height: 30px;
    /* Height of the tip */
    background-color: #f0f0f0;
    /* Match the message box color */
    transform: rotate(45deg);
    /* Angle of the tip */
}

.v-btn .v-icon {
    margin-right: 10px;
    /* Adjust spacing as needed */
}
.message-content {
    color: #4B4B4B; /* Gris plomo */
}

.message-content .content-text {
    color: #4B4B4B; /* Gris plomo */
}

.message-content .patient-text {
    color: #4B4B4B; /* Gris plomo */
    font-weight: bold;
}
</style>
