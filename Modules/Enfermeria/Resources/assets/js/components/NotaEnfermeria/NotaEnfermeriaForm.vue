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
                            style="background-color: white; margin-right: 20px;"></v-text-field>

                      
                    </v-col>
              
                    <v-row>
                        <v-col cols="12">
                            <div class="message-box">
                                <div class="message-content" style="text-align: center;">
                                    <!-- {{ form.ApellidosNombres }}  --> 
                                   ¿{{ contenido }} <strong>{{ paciente }}?</strong>
                                </div>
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


                <!-- <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving"
                    :disabled="loadingForm">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                    :disabled="loadingForm">Eliminar</v-btn> -->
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
            idnota:'',
            paciente:'',
            title: '',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/notas-enfermeria',
            contenido: '',
            today: this.getTodayDate(),
            form: new Form({
                FechaApertura: null,
                FechaCierre: null,
                IdResponsable: null,
                IdNota: null,
                IdAtencion: null,
            }),

            index: null,
            action: null,

        }
    },

    computed: {
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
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

        _valoresNormales() {
            const IdTipoSexo = parseInt(this.ingreso.IdTipoSexo)

            const EdadDias300Anios = 300 * 365;

            return this.triajeValoresNormales.filter(x => {
                const EdadFinalEnDia = x.EdadFinalEnDia != null ? x.EdadFinalEnDia : EdadDias300Anios

                const matchSexo = [IdTipoSexo, 0].includes(x.SexoPaciente)

                const matchEdad = x.EdadInicialEnDia <= this.edadDias && this.edadDias <= EdadFinalEnDia

                return matchSexo && matchEdad
            })
        },

        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
        vnPS() { return this.getValorNormal(this.PS) },
        vnPD() { return this.getValorNormal(this.PD) },
        vnFR() { return this.getValorNormal(this.FR) },
        vnFC() { return this.getValorNormal(this.FC) },
        vnSAT() { return this.getValorNormal(this.SAT) },
        vnPulso() { return this.getValorNormal(this.PULSO) },
        vnTemp() { return this.getValorNormal(this.TEMP) },

    },

    methods: {

        getTodayDate() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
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

        getValorNormal(key) {
            let range = []
            let item = this._valoresNormales.find(x => x.IdTriajeVariable == key) || null
            return item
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
            //             console("hola")e

            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            //  this.ingreso = ingreso
            this.contenido = mensaje

            // if(item.atenciones[0].NombrePacient){
            //     this.paciente = item.atenciones[0].NombrePacient    //obtener nombre paciente
            // }else{
            //     this.obtengonombrepaciente(item.IdAtencion);
            // }

            this.obtengonombrepaciente(item.IdAtencion);   //obtener nombre paciente


            if (action === 'create') {
                this.form.IdAtencion = item.IdAtencion
                //  this.form.IdServicio = item.IdServicio
                this.form.IdSignoVital = item.IdSignoVital
                this.FechaApertura = item.FechaApertura
                this.title = 'APERTURA - NOTA DE ENFERMERIA'
            }
            else if (action === 'cerrarnota') {
                this.title = 'CIERRE - NOTA DE ENFERMERIA'

                this.idnota=item.IdNota
                this.FechaApertura = item.FechaCierre

            }
            else {
                //action eliminar
                this.idnota=item.IdNota

                this.title = 'ELIMINAR - NOTA DE ENFERMERIA'


                console.log("fecha", this.convertirFecha(item.FechaApertura))
                this.form.FechaApertura = this.convertirFecha(item.FechaApertura)

                if (item) {
                    this.form.fill(JSON.parse(JSON.stringify(item))); // Asegurarse de clonar el objeto si es necesario
                }
            }

        },

       async obtengonombrepaciente(id){
            axios.get(`/enfermeria/get_nombre_paciente/${id}`).then(response => {
                let rpta = response.data[0].paciente
                let segundonombre = (rpta.SegundoNombre != null) ? rpta.SegundoNombre : '';
                let tercernombre = (rpta.TercerNombre != null) ? rpta.TercerNombre : '';
                let nombrepaciente = rpta.ApellidoPaterno + ' ' + rpta.ApellidoMaterno + ' ' + rpta.PrimerNombre + ' ' + segundonombre + ' ' + tercernombre
                console.log('nombrepaciente===>',nombrepaciente); // Puedes imprimir la respuesta del servidor en la consola
                // console.log('responseresponseresponse===>',response); // Puedes imprimir la respuesta del servidor en la consola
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
                
                // return
                if (this.action == 'create') {
                    const { data } = await this.form.submit(method, url)
                    this.$toast('success', 'Nota del paciente registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.$emit('submited', { item: data.data })
                     // Redirect to the same page after success (assuming Vue Router)
                    // this.$router.push(this.$router.currentRoute.fullPath);
                    this.close()
                  
                } else if (this.action == 'cerrarnota') {
                    try {
                  
                        await axios.get(`/enfermeria/notas-enfermeria/cerrar-nota/${this.idnota}`)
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
    }
}

</script>

<style>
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
</style>
