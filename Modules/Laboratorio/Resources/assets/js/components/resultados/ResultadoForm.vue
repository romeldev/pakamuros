<template>
    <div class="col-12">
        <div class="col-md-12 col-lg-12 col-xl-12">
            <div class="row">
                <div class="col-lg-3 col-md-6 py-1">
                    <div class="form-group my-0">
                        <label class="control-label font-custom"><strong>LINEA DE TIEMPO</strong></label>
                        <template v-if="!see_more">
                            <a class="control-label font-weight-bold text-info font-custom" @click="see_more = !see_more"><strong>
                                    [+ Visualizar]</strong></a>
                        </template>
                        <template v-else>
                            <a class="control-label font-weight-bold text-info font-custom" @click="see_more = !see_more"><strong>
                                    [- Ocultar]</strong></a>
                        </template>
                    </div>
                </div>
                <div class="col-lg-9 col-md-6 py-1" v-if="streamVal.show()">
                    <div class="row">
                        <div class="col-md-10 col-lg-8">
                            <div style="display: flex">
                                <strong>RESULTADOS PREVIOS</strong>
                                <v-progress-linear color="teal" :buffer-value="streamVal.value()" :value="streamVal.value()"
                                    stream striped class="py-3">
                                    <template v-slot:default="{ value }">
                                        <strong>{{ Math.ceil(value) }}%</strong>
                                    </template>
                                </v-progress-linear>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <AreaForm v-for="(area, i) in areasCmp" :key="i" :IdOrden="IdOrden" :Area="area" />
        <TimeLine :showModal.sync="see_more" :idOrden="IdOrden" />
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
            orden: null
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
