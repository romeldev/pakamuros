<template>
    <div>
        <v-btn @click="onFirmar()" class="primary" :loading="generating">FIRMA</v-btn>

        <v-textarea outlined class="mt-5"
            label="URL"
            name="name"
            textarea
            v-model="url"
        ></v-textarea>

        <v-btn @click="onOpenFirmar()" class="primary">ABRIR FIRMADOR</v-btn>

    </div>
</template>

<script>
export default {
    data() {
        return {
            opening: false,
            url: 'https://sar.regioncajamarca.gob.pe/firmagrc/FirmaGRC.application',
            form: new Form({
                token: null,
                fecha: null,
                ruc: null,
                dni: null,
                pagina: null,
                expedientestamp: null,
                numerostamp: null,
                fechastamp: null,
                local: null,
                localfull: null,
                firmamasiva: null,
                firmatitularavanzada: null,
                esmultiple: null,
                esmultipledestino: null,
                modo: null,
                razon: null,
                numerar: null,
                stampposxy: null,
                firmax: null,
                firmay: null,
                firmaw: null,
                firmah: null,
                rutabajada: null,
                rutasubida: null,
                rutaerror: null,
                rutalogos: null,
                Logos: null,
                visible: null,
            }),

            generating: false,

            url: null,
        }
    },

    methods: {
        
    },

    methods: {
        onOpenFirmar() {
            // this.firmar(this.url)
            const url = `https://sar.regioncajamarca.gob.pe/firmagrc/FirmaGRC.application?data=${this.url}`
            window.open(url, "_blank");

        },

        firmar(data) {
            const url = `https://sar.regioncajamarca.gob.pe/officegrc/OfficeGRC.application?data=${data}`
            window.open(url, "_blank");
        },

        async onFirmar() {
            try {
                this.generating = true
                const {data} = await this.form.get('/firma/archivos/1')
                // console.log(data.data)
                const url = `https://sar.regioncajamarca.gob.pe/firmagrc/FirmaGRC.application?data=${data.data}`
                window.open(url, "_blank");
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al general el link de firma')
            } finally {
                this.generating = false;
            }
        },

        getUrlGenerar()
        {
            return 'https://sar.regioncajamarca.gob.pe/officegrc/OfficeGRC.application?data=eyJub21icmUiOiAiSU5GT1JNRS5kb2N4IiwgInRva2VuIjogIjk1NTYwYjc3OWYzMDUyNGY4OTRiOGQ3MjQ0YmFjOTZiM2E5MjJiNDUiLCAiZXNtdWx0aXBsZSI6IGZhbHNlLCAiZm9ybWEiOiAiSSIsICJlc251ZXZvIjogZmFsc2UsICJlc211bHRpcGxlZGVzdGlubyI6IGZhbHNlLCAiZXNwcmluY2lwYWwiOiBmYWxzZSwgInJ1dGFiYWphZGEiOiAiaHR0cHM6Ly90ZXN0bWFkMy5ob3NwaXRhbGphZW4uZ29iLnBlL3RyYW1pdGUvZG9jdW1lbnRvL2dlbmVyYXIvYmFqYXIvZjc2ODM3MDdiOWFiNDkzODg2MjdmMmRlMDRjMjdmYjciLCAicnV0YXN1YmlkYSI6ICJodHRwczovL3Rlc3RtYWQzLmhvc3BpdGFsamFlbi5nb2IucGUvdHJhbWl0ZS9kb2N1bWVudG8vZ2VuZXJhci9zdWJpci9mNzY4MzcwN2I5YWI0OTM4ODYyN2YyZGUwNGMyN2ZiNyIsICJydXRhZXJyb3IiOiAiaHR0cHM6Ly90ZXN0bWFkMy5ob3NwaXRhbGphZW4uZ29iLnBlL3RyYW1pdGUvZG9jdW1lbnRvL2dlbmVyYXIvZXJyb3IvZjc2ODM3MDdiOWFiNDkzODg2MjdmMmRlMDRjMjdmYjciLCAiZGVtbyI6ICJNQUQzIC0gREVNTyIsICJvcmlnZW50aXR1bG8iOiAiTUFEIENlcm8gUGFwZWwiLCAib3JpZ2VuaW5zdGl0dWNpb24iOiAiR29iaWVybm8gUmVnaW9uYWwgQ2FqYW1hcmNhIiwgIm9yaWdlbmF1dG9yIjogIlJPTUVMIEhBTU1FUkxJTiBESUFaIFJBTU9TIn0=';
        }
    }
}
</script>

<style>

</style>