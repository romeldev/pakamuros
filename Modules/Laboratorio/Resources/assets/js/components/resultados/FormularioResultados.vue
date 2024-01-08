<template>
    <div>test</div>
</template>

<script>
export default {
    props: {
        IdOrden: { type: String / Number },
    },
    data: () => ({
        form: new Form({
        })
    }),
    created(){
        this.fetchOrden()
    },
    methods: {
        async geMeta(){
            let { FETCH } = providers;
            let fallback = (error) => { this.toast2("error", error) }
            let {data} = await FETCH['COMMON_V2']('/laboratorio/common', 'getMetaOrden', fallback);
            this.meta = data;
        },
        fetchOrden() {
            if (!this.IdOrden) return;
            this.form.get(`/lab/orden/${this.IdOrden}`)
        }
    }
}
</script>

<style></style>
