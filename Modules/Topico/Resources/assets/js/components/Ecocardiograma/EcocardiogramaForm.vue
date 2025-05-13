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
                <div width="90px">
                    <v-text-field dense rounded small
                        type="tel" outlined
                        label="N° Cuenta"
                        v-model="form.IdAtencion"
                        hide-details="auto"
                        :loading="loading"
                        :error="form.errors.has('IdAtencion')"
                        :error-messages="form.errors.get('IdAtencion')"
                        append-icon="mdi-magnify"
                        @click:append="buscarAtencion()"
                        @keyup.enter="buscarAtencion()"
                        class="ml-2"
                        @keypress="onlyNumber($event)"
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
                                    <v-col cols="12" sm="7" md="6">
                                        Nombre: {{ atencion.Paciente.ApellidosNombres }} ({{ atencion.Paciente.EdadText }}) <br>
                                        Servicio: {{ atencion.ServicioIngreso }}
                                    </v-col>
                                    <v-col cols="12" sm="5" md="6">
                                        Sexo: {{ atencion.Paciente.Sexo }}  <br>
                                        <span v-if="atencion.Paciente.NroDocumento">
                                            {{ atencion.Paciente.DocIdentidad }}: {{ atencion.Paciente.NroDocumento }} <br>
                                        </span>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                            <v-card-text v-if="action != 'create'">
                                <v-row dense>
                                    <v-col cols="12" sm="8" md="6">
                                        Nombre: {{ this.form.Paciente }} ({{ this.form.Edad  }}) <br>
                                        Servicio: {{ this.form.Servicio  }}
                                    </v-col>
                                    <v-col cols="12" sm="4" md="6">
                                        Sexo: {{ this.form.Sexo  }} <br>
                                        <span v-if="this.form.NroDocumento ">
                                            {{ this.form.DocIdentidad }}: {{ this.form.NroDocumento }}
                                        </span>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12" sm="7" md="7" class="d-flex justify-start">
                        <CorazonSvg 
                            @heart-part-click="addHeartPart"
                            :selectedParts="selectedParts"/>
                    </v-col>
                <!-- </v-row>
                <v-row class="d-flex justify-center" v-if="selectedParts.length > 0"> -->
                    <!-- Tabla de partes seleccionadas -->
                    <v-col cols="12" sm="5" md="5">
                        <div style="max-height: 480px; overflow-y: auto;" class="pa-1" v-if="selectedParts.length > 0">
                            <v-data-table disable-sort
                                :headers="tableHeaders"
                                :items="selectedParts"
                                hide-default-footer
                                disable-filtering
                                disable-pagination
                                class="elevation-2 rounded"
                                hide-details="auto"
                            >
                                <template v-slot:[`item.estado`]="{ item }">
                                        <template class="d-flex justify-center"> 
                                            <!-- class="mt-2 mb-n4" para textarea -->
                                            <v-textarea outlined dense
                                                v-model="item.estado" auto-grow rows="1"
                                                :readonly="readonly" hide-details="auto"
                                                :clearable="clearable"
                                                :error="form.errors.has(``)"
                                                :error-messages="form.errors.get(``)"
                                            ></v-textarea>
                                        </template>
                                </template>
                            </v-data-table>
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
                Conclusiones: null,
                Paciente: null,
                Edad: null,
                Sexo: null,
                IdTipoSexo: null,
                NroDocumento: null,
                DocIdentidad: null,
                Servicio: null
            }),
            // form.IdAtencion: null,
            selectedParts: [],
            tableHeaders: [
                { text: 'Parte del Corazón', value: 'nombre' },
                { text: 'Estado', value: 'estado', align: 'center', width: '250px' }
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
                return 'mdi-face-man'
            } else if(this.atencion.Paciente.IdTipoSexo==2 || this.form.IdTipoSexo == 2){
                return 'mdi-face-woman'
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
                this.form.fill(itemTemp)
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
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
        addHeartPart(part) {
            // Evita duplicados
            if (!this.selectedParts.some(p => p.id === part.id)) {
                this.selectedParts.push({
                    id: part.id,
                    nombre: part.title,
                    estado: 'No evaluado'
                });
            }
        },
        updatePart(updatedPart) {
            // Puedes guardar los cambios o hacer algo con la parte actualizada
            console.log("Parte actualizada:", updatedPart);
        },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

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
