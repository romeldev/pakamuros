<!-- <template>
    <v-dialog v-model="dialog" scrollable width="420" persistent>
        <v-card :loading="loadingMeta">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error"  @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
        
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-col cols="12" >
                <v-textarea 
                    dense 
                    outlined 
                    rows="2" 
                    label="Ingresar Motivo"   
                    v-model="form.MotivoDenegado" 
                    hide-details="auto"
                    :error="form.errors.has('MotivoDenegado')"
                    :error-messages="form.errors.get('MotivoDenegado')">
                </v-textarea>
              
                <div class="d-flex justify-end" style="margin-top: 16px;">
                    <v-btn class="flash" color="primary" @click="onSave()"   :loading="saving">Guardar</v-btn>
                </div>
            </v-col>
        </v-card>
    </v-dialog>
</template> -->
<template>
    <v-dialog v-model="dialog" width="600" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3" ref="form">
                <v-row>
                    <v-col class="d-flex" cols="12" sm="12">
                        <v-textarea dense outlined rows="2" label="Ingresar Motivo" v-model="form.MotivoDenegado"
                            hide-details="auto" :error="form.errors.has('MotivoDenegado')"
                            :error-messages="form.errors.get('MotivoDenegado')">
                        </v-textarea>
                        <!-- <v-spacer></v-spacer>
                <div class="d-flex justify-end">
                    <v-btn class="flash" color="primary" @click="onSave()"   :loading="saving">Guardar</v-btn>
                </div> -->
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn class="flash" color="primary" @click="onSave()" :loading="saving">Guardar</v-btn>
                <!-- <v-btn
            color="success"
            @click="onSubmit()"
            v-if="action == 'edit'"
            :loading="saving"
            :disabled="loadingForm"
            >Actualizar</v-btn
          >
          <v-btn
            color="error"
            @click="onSubmit()"
            v-if="action == 'delete'"
            :loading="saving"
            :disabled="loadingForm"
            >Eliminar</v-btn
          > -->
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-alert-circle',
            title: 'INGRESAR MOTIVO',
            apiResource: "/cqx/sop/solicitud",

            dialog: false,
            loading: false,
            saving: false,
            atencion: null,

            form: new Form({
                IdEstancia: null,
                IdMedico: null,
                IdAtencion: null,
                MotivoDenegado: null,
                id: null,
            }),

            meta: {
                'ParametroRecibirPaciente': 0
            },

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),

        _servicio() {
            return this.servicios.find(x => x.IdServicio === this.atencion?.IdServicioActual) || {}
        },

        esHospi() {
            return this.atencion?.IdTipoServicio == '3'
        },

        seleccionarMedico() {
            return this.meta.ParametroRecibirPaciente == '1' && !!this.$user().IdMedico == false && this.esHospi
        },


    },

    methods: {

        async open({ action, item = null }) {
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            if (action === 'denegar') {
                this.form.id = item.id;  // Asignar el ID de la solicitud
                this.form.MotivoDenegado = item.MotivoDenegado || '';  // Asignar el motivo si ya exist

               // console.log('Formulario abierto en modo de denegación con item:', item);
            }
        },
        async getSolicitud(id) {
            try {
                this.loading = true
                const { data } = await this.form.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos de la programación')
                return null
            } finally {
                this.loading = false
            }
        },
        close() {
            this.dialog = false
            this.atencion = null
            this.form.clear()
            this.form.reset()
        },

        
        async onSave() {
            this.saving = true;  // Indicamos que estamos guardando
            // Validar que el ID esté presente antes de hacer la solicitud
            if (!this.form.id) {
                console.error('El ID es necesario para guardar el motivo');
                this.saving = false;
                return;
            }
            try {
                const response = await axios.post(`/cqx/sop/solicitud/motivo/${this.form.id}/agregar-motivo`, {
                    MotivoDenegado: this.form.MotivoDenegado
                });

                if (response.status === 200) {
                    //console.log('Motivo de denegación guardado correctamente');

                    this.$emit('submited');  // Emitir el evento de que el formulario fue enviado
                    this.close();
                   // this.$refs.motivoDenegarRef?.close();  // Cerrar el formulario
                } else {
                    console.error('Error al guardar el motivo de denegación');
                }
            } catch (error) {
                console.error('Error al conectar con el servidor', error);
            } finally {
                this.saving = false;  // Finalizamos el estado de guardado
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = { service: "getMetaRecibirPaciente" };
                const { data } = await this.form.get("/emergencia/common", { params });
                this.meta = data;
                this.loadedMeta = true;

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },


    }
}
</script>