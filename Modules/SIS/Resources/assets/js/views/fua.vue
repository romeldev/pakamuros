<template>
    <div class="mt-3">
        <FuaAtencionForm ref="FuaAtencionForm"
            @submited="$refs.FuaAtencionList.updateItem($event)"
        />
        <FuaAtencionList ref="FuaAtencionList"
            @click:crud="handleClickCrud($event)"
        />
    </div>
</template>

<script>
import FuaAtencionList from '../components/Fua/FuaAtencionList.vue'
import FuaAtencionForm from '../components/Fua/FuaAtencionForm.vue'
export default {
    components: {
        FuaAtencionList,
        FuaAtencionForm,
    },

    data() {
        return {
            form: new Form({
                IdCuenta: '460395',
            })
        }
    },

    mounted() {
        // this.$nextTick(() => {
        //     this.openFua({action: 'create', item: null, payload: {} })
        // })
    },

    methods: {
        handleClickCrud({action , item}){
            this.$refs.FuaAtencionForm.open({action, item})
        },

        handleVerified(data) {
            this.$refs.FuaAtencionForm.open({action: 'create', item: null, payload: data})
        }
    }
}
</script>

<style>

</style>
