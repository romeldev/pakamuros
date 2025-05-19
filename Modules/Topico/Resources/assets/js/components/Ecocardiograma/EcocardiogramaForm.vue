<template>
    <v-dialog
        v-model="dialog"
        scrollable width="1200"
        persistent
        :fullscreen="$vuetify.breakpoint.mdAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <div style="width: 200px">
                    <v-text-field dense rounded small
                        type="tel" outlined
                        label="N° Cuenta"
                        v-model="form.IdAtencion"
                        hide-details="auto"
                        :loading="loading"
                        :error="form.errors.has('IdAtencion')"
                        :error-messages="form.errors.get('IdAtencion')"
                        append-icon="mdi-magnify"
                        @click:append="validarYBuscar()"
                        @keyup.enter="validarYBuscar()"
                        class="ml-2"
                        @keypress="onlyNumber($event)"
                        @input="validarRangoCuenta"
                        maxlength="8"
                        :disabled="action != 'create'"
                        :clearable="action == 'create'"
                    ></v-text-field>
                </div>
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <!-- <v-row dense v-if="atencion.IdAtencion"> -->
                <v-row>
                    <v-col cols="12" sm="7" md="7">
                        <v-row dense>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="py-1">
                                        <v-icon left :size="20">{{ iconFM }}</v-icon>DATOS DEL PACIENTE 
                                        <!-- <span v-if="this.form.IdAtencion">{{ this.form.IdAtencion }}</span> -->
                                    </v-card-subtitle>
                                    <v-divider class="ma-0"></v-divider>
                                    <v-card-text v-if="action == 'create'">
                                        <v-row>
                                            <v-col cols="12">
                                                Nombre: {{ atencion.Paciente.ApellidosNombres }} ({{ atencion.Paciente.EdadText }}) <br>
                                                Servicio: {{ atencion.ServicioIngreso }} <br>
                                                <span v-if="atencion.Paciente.NroDocumento">
                                                    {{ atencion.Paciente.DocIdentidad }}: {{ atencion.Paciente.NroDocumento }} <br>
                                                </span>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                    <v-card-text v-if="action != 'create'">
                                        <v-row dense>
                                            <v-col cols="12">
                                                Nombre: {{ this.form.Paciente }} ({{ this.form.Edad  }}) <br>
                                                Servicio: {{ this.form.Servicio  }} <br>
                                                <span v-if="this.form.NroDocumento ">
                                                    {{ this.form.DocIdentidad }}: {{ this.form.NroDocumento }}
                                                </span>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <v-col cols="12" class="d-flex justify-start">
                                <!-- <span>{{this.action}}</span> -->
                                <CorazonSvg :action="action" @heart-part-click="addHeartPart" @all-heart-parts="setAllHeartParts"/>
                            </v-col>
                        </v-row>  
                    </v-col>
                    <v-col cols="12" sm="5">
                        <v-row dense>
                            <v-col cols="12" sm="12">
                                <v-textarea outlined dense label="Situs"
                                    v-model="form.Situs" auto-grow rows="1"
                                    :readonly="readonly" hide-details="auto"
                                    :clearable="clearable"
                                    :error="form.errors.has(`Situs`)"
                                    :error-messages="form.errors.get(`Situs`)"
                                ></v-textarea>
                            </v-col>
                            <v-col cols="6" sm="12">
                                <v-textarea outlined dense label="Concordancia A-V"
                                    v-model="form.ConcordanciaAV" auto-grow rows="1"
                                    :readonly="readonly" hide-details="auto"
                                    :clearable="clearable"
                                    :error="form.errors.has(`ConcordanciaAV`)"
                                    :error-messages="form.errors.get(`ConcordanciaAV`)"
                                ></v-textarea>
                            </v-col>
                            <v-col cols="6" sm="12">
                                <v-textarea outlined dense label="Concordancia V-A"
                                    v-model="form.ConcordanciaVA" auto-grow rows="1"
                                    :readonly="readonly" hide-details="auto"
                                    :clearable="clearable"
                                    :error="form.errors.has(`ConcordanciaVA`)"
                                    :error-messages="form.errors.get(`ConcordanciaVA`)"
                                ></v-textarea>
                            </v-col>
                            <v-col cols="6" sm="12">
                                <v-textarea outlined dense label="Comunicación AO-Pulmonar"
                                    v-model="form.ComunicacionAO" auto-grow rows="1"
                                    :readonly="readonly" hide-details="auto"
                                    :clearable="clearable"
                                    :error="form.errors.has(`ComunicacionAO`)"
                                    :error-messages="form.errors.get(`ComunicacionAO`)"
                                ></v-textarea>
                            </v-col>
                            <v-col cols="6" sm="12">
                                <v-textarea outlined dense label="Arterias Coronarias"
                                    v-model="form.ArteriasCoronarias" auto-grow rows="1"
                                    :readonly="readonly" hide-details="auto"
                                    :clearable="clearable"
                                    :error="form.errors.has(`ArteriasCoronarias`)"
                                    :error-messages="form.errors.get(`ArteriasCoronarias`)"
                                ></v-textarea>
                            </v-col>
                            <v-col cols="12" sm="12">
                                <div style="max-height: 340px; overflow-y: auto;" class="pa-1">
                                    <v-data-table disable-sort
                                        :headers="tableHeaders"
                                        :items="selectedParts"
                                        hide-default-footer
                                        disable-filtering
                                        disable-pagination
                                        :mobile-breakpoint="960"
                                        class="elevation-2 rounded"
                                        hide-details="auto"
                                    >
                                        <template v-slot:[`item.Comentario`]="{ item, index }">
                                                <template class="d-flex justify-center"> 
                                                    <!-- class="mt-2 mb-n4" para textarea -->
                                                    <v-textarea outlined dense
                                                        v-model="item.Comentario" auto-grow rows="1"
                                                        :readonly="readonly" hide-details="auto"
                                                        :clearable="clearable"
                                                        :error="form.errors.has(`PartesCorazon.${index}.Comentario`)"
                                                        :error-messages="form.errors.get(`PartesCorazon.${index}.Comentario`)"
                                                    ></v-textarea>
                                                </template>
                                        </template>
                                    </v-data-table>
                                    <v-alert
                                        v-if="showPartsError" dense outlined
                                        type="error" class="mt-2"
                                    >
                                        Debes seleccionar al menos una parte del corazón.
                                    </v-alert>
                                </div>
                                <v-textarea outlined dense label="Conclusiones" class="mt-1 pa-1"
                                    v-model="form.Conclusiones" auto-grow rows="2"
                                    :readonly="readonly" hide-details="auto"
                                    :clearable="clearable"
                                    :error="form.errors.has(`Conclusiones`)"
                                    :error-messages="form.errors.get(`Conclusiones`)"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-col>

                <!-- </v-row>
                <v-row class="d-flex justify-center" v-if="selectedParts.length > 0"> -->
                    <!-- Tabla de partes seleccionadas -->

                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import CorazonSvg from "../Ecocardiograma/CorazonSvg.vue";
export default {

    components: {
        CorazonSvg,
    },

    data() {
        return {
            icon: 'mdi-heart-cog',
            title: 'ECOCARDIOGRAMA',
            apiResource: '/topico/ecocardiograma',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdEcocardiograma: null,
                IdAtencion: null,

                Situs: null,
                ConcordanciaAV: null,
                ConcordanciaVA: null,
                ComunicacionAO: null,
                ArteriasCoronarias: null,

                Conclusiones: null,
                Paciente: null,
                Edad: null,
                Sexo: null,
                IdTipoSexo: null,
                NroDocumento: null,
                DocIdentidad: null,
                Servicio: null,
                FechaRegistro: null,
                IdUsuarioCrea: null,

                PartesCorazon: [] // Añade este campo
            }),
            // form.IdAtencion: null,
            allHeartParts: [],
            selectedParts: [],
            showPartsError: false,
            tableHeaders: [
                { text: 'N°', value: 'Numero', align: 'center' },
                { text: 'Parte del Corazón', value: 'Nombre' },
                { text: 'Comentario', value: 'Comentario', align: 'center', width: '250px' }
            ],

            atencion: {
                Paciente: {}
            },

            action: null,
            loadingMeta: false,
            loadedMeta: false,
        };
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
        iconFM() {
            if(this.atencion.Paciente.IdTipoSexo==1 || this.form.IdTipoSexo == 1){
                return 'mdi-face-man blue--text'
            } else if(this.atencion.Paciente.IdTipoSexo==2 || this.form.IdTipoSexo == 2){
                return 'mdi-face-woman pink--text'
            }
            return 'mdi-gender-male-female'
        },
    },

    methods: {
        async open({ action, item = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            //   if (!this.loadedMeta) this.getMeta()

            if (action !== 'create') {
                const itemTemp = JSON.parse(JSON.stringify(item))
                
                // Asignar los datos principales al formulario
                this.form.fill(itemTemp)
                
                // Asignar las partes del corazón a selectedParts
                this.selectedParts = itemTemp.PartesCorazon || []
            } else {
                // Resetear selectedParts para creación
                this.selectedParts = []
            }
        },

        close() { //puede ser closeForm
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.atencion = {
                Paciente: {}
            }
            this.selectedParts = []
            this.showPartsError = null
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
        validarRangoCuenta() {
            let accountNumber = this.form.IdAtencion;
            
            // Si es null/undefined, lo convierte a string vacío
            accountNumber = accountNumber || '';
            
            // Si excede 8 dígitos, recorta el valor
            if (accountNumber.length > 8) {
                this.form.IdAtencion = accountNumber.slice(0, 8);
                return;
            }
            
            // Valida la longitud mínima (6) solo al buscar o perder foco
            if (accountNumber.length > 0 && accountNumber.length < 6) {
                this.form.errors.set('IdAtencion', 'Ingresa un N° de Cuenta válido');
            } else {
                this.form.errors.clear('IdAtencion');
            }
        },
        // Método para recibir las zonas del hijo
        setAllHeartParts(zones) {
            this.allHeartParts = zones;
        },
        addHeartPart(part) {
            // Evita duplicados
            if (!this.selectedParts.some(p => p.Zona === part.Zona)) {
                // Agrega el nuevo elemento
                this.selectedParts.push({
                    Zona: part.Zona,
                    Nombre: part.Nombre,
                    Comentario: null,
                    Numero: part.Numero
                });
                
                // Ordena el array después de agregar
                this.selectedParts.sort((a, b) => a.Numero - b.Numero);
            }
        },
        updatePart(updatedPart) {
            // Puedes guardar los cambios o hacer algo con la parte actualizada
            console.log("Parte actualizada:", updatedPart);
        },
        async onSubmit() {
            try {
                if (this.selectedParts.length === 0) {
                    this.showPartsError = true; // Mostrar mensaje
                    // this.$toast('error', 'Debes seleccionar al menos una parte del corazón.'); // Opcional: toast adicional
                    return;
                }
                this.showPartsError = false;

                this.saving = true
                this.form.clear()

                // 🔽 Combinar todas las partes con Comentarios por defecto 🔽
                const allPartsWithStatus = this.allHeartParts.map(part => {
                    const selectedPart = this.selectedParts.find(p => p.Zona === part.Zona);
                    return {
                        Zona: part.Zona,
                        Nombre: part.Nombre,
                        Comentario: selectedPart ? selectedPart.Comentario : "Normal", // "Normal" por defecto
                        Numero: part.Numero,
                    };
                });

                this.form.PartesCorazon = allPartsWithStatus; // Asignar al formulario

                const method = this.action == 'edit' ? 'PUT' : this.action == 'delete' ? 'DELETE' : 'POST'; 
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdEcocardiograma}`
                const { data } = await this.form.submit(method, url)

                if (this.action == 'create') {
                    this.$toast('success', 'Ecocardiograma Registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex, })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Ecocardiograma Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.itemIndex, })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Ecocardiograma Eliminada!');
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }   
                this.close() // Asegúrate de cerrar el formulario después de la operación exitosa
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
        onHeartClick(isActive) {
            console.log('Corazón clickeado:', isActive)
            // Tu lógica aquí
        },
        validarYBuscar() {
            const cuenta = this.form.IdAtencion;
            if (cuenta && cuenta.length >= 6) {
                this.buscarAtencion();
            } else {
                // Opcional: muestra una alerta, un snackbar o simplemente no hace nada
                this.$toast('warning','Ingrese N° Cuenta válido'); // si usas vue-toast
            }
        },
        async buscarAtencion() {
            try {
                this.loading = true;
                // Enviar el ID directo en la URL (no como params)
                const { data } = await this.form.get(`/topico/buscar-atencion/${this.form.IdAtencion}`);
                
                if (data) {
                    this.atencion = data.data; // Asume estructura estándar de Laravel Resource
                } else {
                    this.atencion = null;
                    this.$toast('info','Erro al sincronizar la Atención');
                }
            } catch (error) {
                this.$toast('error','No se encontró la el N° de Cuenta');
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>

<style scoped>
/* Estilo para debug: resaltar áreas al pasar el mouse */
area:hover {
    opacity: 0.5;
}
</style>
