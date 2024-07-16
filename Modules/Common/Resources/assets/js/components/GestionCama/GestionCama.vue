<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-btn small @click="getCamas()" :loading="loading" class="info ml-3">Recargar</v-btn>
                <!-- <v-btn small @click="getMeta()" :loading="loadingMeta" class="info ml-3">Meta</v-btn> -->
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">

                <v-row>
                    <v-col cols="12" sm="6">
                        <v-autocomplete clearable
                            dense
                            outlined
                            :items="meta.servicios"
                            item-text="Nombre"
                            item-value="IdServicio"
                            label="Servicio"
                            v-model="form.IdServicio"
                            :loading="loadingMeta"
                            hide-details="auto"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-autocomplete
                            dense
                            outlined
                            :items="meta.estados"
                            item-text="Descripcion"
                            item-value="IdEstado"
                            label="Estado"
                            v-model="form.IdEstado"
                            hide-details="auto"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-autocomplete
                            dense
                            outlined
                            :items="meta.tipos"
                            item-text="Descripcion"
                            item-value="IdEstado"
                            label="Tipo"
                            v-model="form.IdTipo"
                            hide-details="auto"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-text-field
                            dense
                            outlined
                            label="Historia"
                            v-model="form.NumeroHistoria"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-text-field
                            dense
                            outlined
                            label="Cuenta"
                            v-model="form.IdCuenta"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field
                            dense
                            outlined
                            label="Apellidos"
                            v-model="form.Apellidos"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                </v-row>


                <v-row>
                    <v-col cols="12" v-for="(servicio, i) in _servicios" :key="i">
                        <v-row>
                            <v-col cols="12" class="py-1">
                                <span class="font-weight-bold text-uppercase text-h6">{{ servicio.Nombre }}</span>
                            </v-col>
                            <v-col cols="12" sm="6" md="4" v-for="(cama, j) in servicio.Camas" :key="j">
                                <v-card outlined :color="cama.Estado?.Color || ''">
                                    <v-card-subtitle class="d-flex py-2">
                                        <span class="font-weight-bold text-uppercase">{{ `${cama.Tipo.Descripcion} ${cama.Codigo}` }}</span>
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <div class="text-truncate">
                                            <span v-if="cama.IdPaciente">
                                                <v-avatar color="white" size="28" title="Masculino" v-if="cama.Paciente.IdTipoSexo==1">
                                                    <v-icon dark color="blue">
                                                        mdi-face-man
                                                    </v-icon>
                                                </v-avatar>
                                                <v-avatar color="white" size="28" title="Femenino" v-else>
                                                    <v-icon dark color="pink">
                                                        mdi-face-woman
                                                    </v-icon>
                                                </v-avatar>
                                                {{ cama.Paciente.ApellidosNombres }}
                                            </span>
                                            <span v-else>
                                                <v-avatar color="white" size="28" title="Libre">
                                                    <v-icon dark color="grey">
                                                        mdi-incognito
                                                    </v-icon>
                                                </v-avatar>
                                            </span>
                                        </div>
                                        <div class="font-weight-bold">
                                            HISTORIA: {{ cama.Paciente.NumeroHistoria }}
                                        </div>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>

                <!-- <div v-for="(servicio, key) in _servicios" :key="key">
                    <v-row>
                        <v-col cols="12" sm="6" md="4" v-for="(cama, key2) in servicio.Camas" :key="key2">
                            {{ cama.Codigo }}
                        </v-col>
                    </v-row>
                </div> -->
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex';
export default {
    data() {
        return {
            icon: 'mdi-bed',
            title: 'GESTION DE CAMAS',
            dialog: false,
            saving: false,
            loading: false,
            form: new Form({
                IdServicio: null,
                IdEstado: null,
                IdTipo: null,
                NumeroHistoria: null,
                IdCuenta: null,
                Apellidos: null,
            }),

            camas: [],

            meta: {
                tipos: [],
                estados: [],
                servicios: [],
            },
            loadedMeta: false,
            loadingMeta: false,
        }
    },

    mounted() {
        this.open()
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios || []
        }),

        _servicios() {
            let IdServicios = this.camas.flatMap(cama => [cama.IdServicioPropietario, cama.IdServicioActual]);

            let servicios = [...new Set(IdServicios)].map(IdServicio => {
                let servicio =  this.servicios.find(x => x.IdServicio === IdServicio)

                if(servicio) {
                    let camas = this.camas.filter(cama => {
                        let found = cama.IdServicioPropietario === IdServicio


                        if(this.form.IdServicio) {
                            found = found && cama.IdServicioPropietario === this.form.IdServicio
                        }

                        if(this.form.NumeroHistoria) {
                            found = found && cama.Paciente.NumeroHistoria && cama.Paciente.NumeroHistoria.startsWith(this.form.NumeroHistoria)
                        }

                        return found
                    })




                    servicio.Camas = camas
                    return servicio
                }else {
                    return null
                }
            })
            .filter(x => x && x.Camas.length > 0)
            .sort((a, b) => a.Nombre.localeCompare(b.Nombre));
            
            return servicios;
        }
    },

    methods: {

      

        async open() {
            this.dialog = true
            if(!this.loadedMeta) await this.getMeta()

            this.getCamas()
        },

        close() {
            this.dialog = false
        },

        async getCamas() {
            try {
                this.loading = true
                this.camas = []
                const { data } = await axios.get('/common/camas')
                this.camas = data.data.map(cama => {
                    cama.Tipo = this.meta.tipos.find(x => x.IdTipo === cama.IdTipo)
                    cama.Estado = this.meta.estados.find(x => x.IdEstado === cama.IdEstado)
                    return cama
                })
            } catch (error) {
                this.$toast('error', 'Error al cargar las camas')
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaCamaForm' }
                const {data} = await axios.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style>

</style>
