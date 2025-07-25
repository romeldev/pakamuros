<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text>
                <v-alert text color="susalud" dense>
                    <v-row no-gutters>
                        <v-col cols="12" sm="4">
                            <v-icon>mdi-pound-box</v-icon>
                            {{ form.id }}
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-icon v-if="!!form.createdAt">mdi-calendar</v-icon>
                            {{ form.createdAt ? $moment(form.createdAt).format('DD/MM/YYYY HH:mm A') : '' }}
                        </v-col>
                        <v-col cols="12" sm="4" class="text-right">
                            <v-icon v-if="!!form.createdAt">mdi-flash</v-icon>
                            {{ _duration }}
                        </v-col>
                    </v-row>
                </v-alert>

                <v-alert v-if="!!form.error" type="error" text dense>
                    {{ form.error }}
                </v-alert>

                <v-card outlined>
                    <v-tabs v-model="tab" background-color="susalud" dark centered>
                        <v-tab key="request">
                            <v-icon left>mdi-email-fast</v-icon>
                            Request
                        </v-tab>
                        <v-tab key="response">
                            <v-icon left>mdi-mailbox</v-icon>
                            Response
                        </v-tab>
                    </v-tabs>

                    <v-tabs-items v-model="tab" class="ma-3">
                        <v-tab-item key="request">
                            <pre class="ma-0">{{ form.reqBean }}</pre>
                        </v-tab-item>
                        <v-tab-item key="response">
                            <pre class="ma-0">{{ form.resBean }}</pre>
                        </v-tab-item>
                    </v-tabs-items>
                </v-card>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-cube-outline',
            title: 'TRANSACCIÓN',
            apiResource: '/susalud/transacciones',
            dialog: false,
            saving: false,
            loading: false,
            action: null,

            form: new Form({
                id: null,
                reqCode: null,
                reqBean: null,
                reqXml: null,
                resCode: null,
                resBean: null,
                resXml: null,
                error: null,
                attemptAt: null,
                createdAt: null,
                updatedAt: null,
            }),

            tab: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },

        _reqXml() {
            return this.form.reqXml ? this.form.reqXml.replace(/</g, '&lt;').replace(/>/g, '&gt;') : '';
        },
        _resXml() {
            return this.form.resXml ? this.form.resXml.replace(/</g, '&lt;').replace(/>/g, '&gt;') : '';
        },
        _duration() {
            if (this.form.createdAt && this.form.updatedAt) {
                const start = this.$moment(this.form.createdAt);
                const end = this.$moment(this.form.updatedAt);
                return end.diff(start, 'milliseconds') + ' ms';
            }
            return '';
        },
    },

    mounted() {
        // this.open({ action: 'show', item: { id: 408 } })
    },

    methods: {

        async open({ action, item = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if (this.action !== 'create') {
                this.loading = true
                const { data } = await axios.get(`${this.apiResource}/${item.id}`)
                this.form.fill(data.data)
                this.loading = false
            }
        },

        close() { //puede ser closeForm
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },
    }
}
</script>

<style scoped></style>
