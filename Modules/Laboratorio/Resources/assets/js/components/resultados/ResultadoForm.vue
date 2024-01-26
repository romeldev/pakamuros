<template>
    <div>
        <v-toolbar color="warning" dense class="fixed-bar">
            <v-btn small class="mr-2" @click="back()" :loading="busy" text dark>
                <v-icon left dark class="mr-1">
                    mdi-arrow-left-bold-box-outline
                </v-icon>
                Atrás
            </v-btn>
            <v-icon dark>{{ this.form.orden.Sexo != 'Femenino' ? 'mdi-face-man' : 'mdi-face-woman' }}</v-icon>
            <span class="mr-3 text-white">
                <strong>
                    {{ `${this.form.orden?.ApellidosNombres} - ${this.form.orden?.Edad}` }}
                </strong>
            </span>
            <span class="mr-3 text-white"> <strong>({{ this.form.orden?.DescripcionServicio }})</strong> </span>

            <v-spacer></v-spacer>
            <v-btn rounded small @click="see_more = !see_more" depressed>
                <v-icon left>mdi-history</v-icon>
                Historial
            </v-btn>
        </v-toolbar>
        <v-row dense no-gutters justify="space-between">
            <!-- <v-col cols="auto">
                <template>
                    <v-btn class="font-weight-bold font-custom control-label" :color="see_more ? 'error' : 'primary'" small
                        text @click="see_more = !see_more">
                        <strong>LINEA DE TIEMPO</strong>
                        <strong> {{ see_more ? "[- Ocultar]" : "[+ Visualizar]" }}
                        </strong>
                    </v-btn>
                </template>
            </v-col> -->
            <v-col class="text-center" cols="12">
                <v-progress-circular v-if="busy" size="200" indeterminate color="success"></v-progress-circular>
            </v-col>
            <v-col cols="12">
                <AreaForm v-for="(area, i) in areasCmp" :key="i" :IdOrden="IdOrden" :Area="area" />
                <TimeLine :showModal.sync="see_more" :idOrden="IdOrden" />
            </v-col>
        </v-row>
        <!-- <v-footer fixed app class="text--accent-3 sticky-element py-3" style="height: 3rem; z-index: 10000">
            <v-btn color="error" class="mx-3" @click="back()" :loading="busy">
                <v-icon left dark class="mr-1">
                    mdi-arrow-left-bold-box-outline
                </v-icon>
                Atrás
            </v-btn>
            <span v-if="form.orden" class="deep-orange--text accent-4">
                PACIENTE: {{ fotter }}
            </span>
            <v-spacer></v-spacer>
        </v-footer> -->
    </div>
</template>

<script>
import AreaForm from './AreaForm.vue'
import TimeLine from "./TimeLine.vue";
export default {
    props: {
        IdOrden: { type: String / Number },
    },
    components: {
        AreaForm,
        TimeLine
    },
    data: () => ({
        prevRoute: null,
        see_more: false,
        busy: false,
        form: new Form({
            orden: null,
        }),
        streamVal: {
            cancelToken: axios.CancelToken.source(),
            total: 0,
            loaded: 0,
            value: function () {
                return (this.loaded * 100) / this.total;
            },
            show: function () {
                return this.total != this.loaded;
            },
        },
    }),
    computed: {
        areasCmp() {
            return this.form.orden?.Areas || []
        },
        fotter() {
            if (!this.form.orden) return null;
            return this.form.orden.ApellidosNombres + ' - ' + this.form.orden.Edad + ' - ' + this.form.orden.Sexo + ' - ' + this.form.orden.DescripcionServicio;
        }
    },
    beforeRouteEnter(to, from, next) {
        next((vm) => {
            vm.prevRoute = from;
        });
    },
    created() {
        this.geMeta()
    },
    methods: {
        async geMeta() {
            this.busy = true;
            let { FETCH } = providers;
            let fallback = (error) => { this.toast2("error", error) }
            let params = {
                service: 'getMetaResult',
                params: {
                    IdOrden: this.IdOrden
                }
            }
            try {
                let { data } = await FETCH['COMMON_V2']('/laboratorio/common', params, fallback);
                this.form.orden = data;
            } catch (error) {
                this.toast2("error", error)
            } finally {
                this.busy = false;
            }
        },
        fetchOrden() {
            if (!this.IdOrden) return;
            this.form.get(`/lab/orden/${this.IdOrden}`)
        },
        back() {
            this.prevRoute.name === null
                ? this.$router.push({ name: "laboratorio.orden.index" })
                : this.$router.back();
        }
    }
}
</script>

<style scoped>
.fixed-bar {
    position: sticky;
    position: -webkit-sticky;
    /* for Safari */
    top: 64px;
    z-index: 2;
}
</style>
