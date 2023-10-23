<template>
    <div>
        <DialogPrinter ref="DialogPrinter" multiple/>
    </div>
</template>

<script>
import DialogPrinter from '@moduleCommon/components/Dialog/DialogPrinter.vue'
export default {
    components: {
        DialogPrinter,
    },

    data() {
        return {
            
        }
    },

    mounted() {

        

        const items = [
            {
                source: 'url',
                content: 'http://sgh.test/common/receta-servs/74246/ticket',
                printer: null,
            },
        ]
        this.$refs.DialogPrinter.open(items)
    },

    methods: {
        generateReport() {


            if(this.validaGeneraHis()) {

            }

            const params = [
                `IdMedico=${this.form.IdMedico}`,
                `IdServicio=${this.form.IdServicio}`,
                `BuscarPor=${this.form.BuscarPor}`,
                `Fecha=${this.form.Fecha}`,
                `Turno=${this.form.Turno}`,
            ].join('&')
            
            window.open(`/externa/atenciones/reporte/his?${params}`, '_blank')
        },

        validaGeneraHis() {
            
        },

        onChangeBuscarPor() {
            if(this.form.BuscarPor=='MesAtencion') {
                if(this.form.Fecha==null) {
                    this.form.Fecha = this.$moment().format('YYYY-MM')
                }else {
                    this.form.Fecha = this.$moment(this.form.Fecha).format('YYYY-MM')
                }
            }else {
                if(this.form.Fecha==null) {
                    this.form.Fecha = this.$moment().format('YYYY-MM-DD')
                }else {
                    this.form.Fecha = this.$moment(this.form.Fecha).format('YYYY-MM-DD')
                }
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReporteHis',
                }
                const {data} = await this.form.get('/externa/common', {params})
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
