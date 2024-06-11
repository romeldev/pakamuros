<template>
    <v-card outlined class="ma-2">
        <v-card-title>HL7 Test</v-card-title>
        <v-card-text>
            <v-row>
                <v-col>
                    <v-text-field label="Test" outlined></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data: () => ({
        form: new Form({
            IdCuenta: null,
            ADT: null,
            ORM: null,
        })
    })
    ,
    methods: {
        async submit() {
            try {
                let {data} = await this.form.post('/api/hl7/test')
                console.log(data)
            } catch (error) {

            }
        }
    }
}
</script>

<style></style>
