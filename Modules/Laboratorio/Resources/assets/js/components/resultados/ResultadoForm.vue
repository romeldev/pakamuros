<template>
    <div>
        <div class="col-12">
            <div class="row">
                <div class="col-12 py-1">
                    <div class="form-group my-0">
                        <label class="control-label font-custom"><strong>LINEA DE TIEMPO</strong></label>
                        <template v-if="!see_more">
                            <a class="control-label font-weight-bold text-info font-custom"
                                @click="see_more = !see_more"><strong>
                                    [+ Visualizar]</strong></a>
                        </template>
                        <template v-else>
                            <a class="control-label font-weight-bold text-info font-custom"
                                @click="see_more = !see_more"><strong>
                                    [- Ocultar]</strong></a>
                        </template>
                    </div>
                </div>
            </div>
            <AreaForm v-for="(area, i) in areasCmp" :key="i" :IdOrden="IdOrden" :Area="area" />
            <TimeLine :showModal.sync="see_more" :idOrden="IdOrden" />
        </div>
        <v-footer fixed app class="text--accent-3 sticky-element py-3" style="height: 3rem">
            <span v-if="form.orden" class="deep-orange--text accent-4">PACIENTE:
                {{
                    `${form.orden?.ApellidosNombres} - ${form.orden?.Edad} - ${form.orden?.Sexo} -
                                ${form.orden?.DescripcionServicio}`
                }}
            </span>
            <v-spacer></v-spacer>
        </v-footer>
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
        see_more: false,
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
        }
    },
    created() {
        this.geMeta()
    },
    methods: {
        async geMeta() {
            let { FETCH } = providers;
            let fallback = (error) => { this.toast2("error", error) }
            let params = {
                service: 'getMetaResult',
                params: {
                    IdOrden: this.IdOrden
                }
            }
            let { data } = await FETCH['COMMON_V2']('/laboratorio/common', params, fallback);
            this.form.orden = data;
        },
        fetchOrden() {
            if (!this.IdOrden) return;
            this.form.get(`/lab/orden/${this.IdOrden}`)
        }
    }
}
</script>

<style></style>
