<template>
    <v-card outlined>
        <v-card-text>
            <v-select :items="meta['tiposRiesgos']"></v-select>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },
    data: () => ({
        meta: []
    }),
    created(){
        this.getMeta();
    },
    methods:{
        async getMeta(){
            try {
                let params = { service: 'metaRQCardio'}
               let { data } = await axios.get('/cqx/common');
               console.log(data);
            } catch (error) {

            }
        }
    }
}
</script>

<style></style>
