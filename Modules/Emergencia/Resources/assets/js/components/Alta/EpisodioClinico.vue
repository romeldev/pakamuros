<template>
    <v-card outlined>
        <v-card-subtitle class="pb-1 pt-2">{{ title }}</v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- IdEpisodio -->
                <v-col cols="12" >
                    <v-select dense single-line clearable
                        :items="_episodios"
                        item-value="IdEpisodio"
                        item-text="text"
                        label="Episodio"
                        v-model="form.IdEpisodio"
                        hide-details="auto"
                        :error="form.errors.has('IdEpisodio')"
                        :error-messages="form.errors.get('IdEpisodio')"
                        :loading="loadingEpisodios"

                        :disabled="form.EpisodioNuevo"
                    >
                        <template v-slot:item="{item}">
                            <v-list-item-content>
                                <v-list-item-title>
                                    {{ item.text }}
                                    <v-chip outlined color="error" x-small class="ml-3" v-if="item.FechaCierre">Cerrado</v-chip>
                                    <v-chip outlined color="success" x-small class="ml-3" v-else>Abierto</v-chip>
                                </v-list-item-title>
                                <v-list-item-subtitle>
                                    Fecha: {{ item.FechaApertura | moment('DD/MM/YYYY')}}
                                    <span v-if="item.FechaCierre">
                                        - {{ item.FechaCierre | moment('DD/MM/YYYY')}}
                                    </span>
                                    <br>
                                    Servicio: {{item.Servicio}} <br>
                                    Tipo: {{item.TipoServicio}} <br>
                                    Cuenta: {{item.IdCuentaAtencion}} -  {{item.FechaIngreso | moment('DD/MM/YYYY')}}
                                </v-list-item-subtitle>
                            </v-list-item-content>
                        </template>
                    </v-select>
                </v-col>
                <!-- EpisodioNuevo -->
                <v-col cols="12">
                    <v-checkbox dense
                        label="Nuevo Episodio"
                        v-model="form.EpisodioNuevo"
                        hide-details="auto"
                        :error="form.errors.has('EpisodioNuevo')"
                        :error-messages="form.errors.get('EpisodioNuevo')"
                        @change="form.IdEpisodio = null"
                    ></v-checkbox>
                </v-col>
                <!-- EpisodioCerrar -->
                <v-col cols="12">
                    <v-checkbox dense
                        label="Cierre de Episodio"
                        v-model="form.EpisodioCerrar"
                        hide-details="auto"
                        :error="form.errors.has('EpisodioCerrar')"
                        :error-messages="form.errors.get('EpisodioCerrar')"
                    ></v-checkbox>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
    },

    data() {
        return {
            title: 'EPISODIO CLINICO',
            loadingEpisodios: false,
            episodios: [],
        }
    },
    
    computed: {
        _episodios() {
            return this.episodios.map(episodio => {
                return {
                    ...episodio,
                    disabled: false
                    // disabled: !!x.FechaCierre
                }
            })
        }
    },

    methods: {
        async getEpisodios(IdPaciente) {
            try {
                this.loadingEpisodios = true
                const {data} = await axios.get(`/emergencia/pacientes/${IdPaciente}/episodios-clinicos`)
                this.loadingEpisodios = true
                this.episodios = data.data.map(x => {
                    return {
                        ...x,
                        text: `Episodio #${x.IdEpisodio}`
                    }
                })
            } catch (error) {
                console.log('error', error.message)
                this.$toast('error', 'No se pudo obtener los episodios clinicos')
            } finally {
                this.loadingEpisodios = false
            }
        },
    }
}
</script>

<style>

</style>
