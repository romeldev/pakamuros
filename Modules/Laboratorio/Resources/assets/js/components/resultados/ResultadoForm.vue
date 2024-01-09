<template>
    <div class="col-12">
        <AreaForm v-for="(area, i) in areasCmp" :key="i" :IdOrden="IdOrden" :Area="area" />
    </div>
</template>

<script>
import AreaForm from './AreaForm.vue'
export default {
    props: {
        IdOrden: { type: String / Number },
    },
    components: {
        AreaForm
    },
    data: () => ({
        form: new Form({
            orden: null
        })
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
