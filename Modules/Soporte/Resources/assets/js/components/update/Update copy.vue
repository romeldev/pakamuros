<template>
    <div class="row">
        <v-card flat width="100%">
            <v-card-title class="justify-center d-block">
                <p class="text-center text-muted mb-0 mt-2">
                    Disponible para instalaciones con el script Docker desde Setiembre 2024
                </p>
                <div class="text-center mt-2">
                    <v-btn @click.prevent="start()" :loading="form.busy">Iniciar Proceso</v-btn>
                </div>
                <p class="text-center text-muted mb-0 mt-2">Versión actual: <span>{{ version }}</span></p>
                <p class="text-right mb-0 mt-2"><a
                        href="https://gitlab.com/b.mendoza/facturadorpro3/-/wikis/Script-Update-Docker"
                        class="text-info" target="BLANK">Actualización alternativa con script</a></p>
                <p class="text-right mb-0 mt-2">
                    <v-tooltip content="Instalaciones anteriores de Mayo 2020" placement="top">
                        <a href="https://gitlab.com/b.mendoza/facturadorpro3/-/wikis/config-auto-update"
                            class="text-info" target="BLANK">Configuación para disponer de actualiciones automáticas</a>
                    </v-tooltip>
                </p>
            </v-card-title>
            <v-card-text>
                <v-timeline align-top :dense="$vuetify.breakpoint.smAndDown">
                    <v-timeline-item>
                        <template v-slot:icon>
                            <v-avatar>
                                <v-icon>mdi-git</v-icon>
                            </v-avatar>
                        </template>
                        timeline item
                    </v-timeline-item>
                    <v-timeline-item class="text-right">
                        timeline item
                    </v-timeline-item>
                    <v-timeline-item>timeline item</v-timeline-item>
                </v-timeline>

                <div v-if="content.status == true && content.step == 'updating'" id="response-content">

                    <h3>Obteniendo rama del repositorio</h3>
                    <v-progress-circular :value="branch.percent" :size="100" :width="10"
                        color="primary"></v-progress-circular>
                    <!-- <el-progress :percentage="branch.percent"></el-progress> -->

                    <div v-if="branch.status == 'success'">
                        <h4>Rama actual: <strong>{{ branch.name }}</strong></h4>
                        <span class="text-danger">{{ branch.error }}</span><br>
                        <!-- <span class="text-danger">{{branch.status}}</span> -->
                        <hr>
                        <h3>Descargando actualización</h3>
                        <h4>Log: {{ pull.content }}</h4>
                        <span class="text-danger">{{ pull.error }}</span><br>
                        <!-- <span class="text-danger">{{pull.status}}</span> -->
                    </div>

                    <div v-if="pull.status == 'success'">
                        <div v-if="pull.updated == false">
                            <div v-if="artisan.migrate.status == 'success'">
                                <hr>
                                <h3>Corriendo migraciones en administrador</h3>
                                <h4>Log: {{ artisan.migrate.content }}</h4>
                                <span class="text-danger">{{ artisan.migrate.error }}</span><br>
                            </div>

                            <div v-if="artisan.tenancy_migrate.status == 'success'">
                                <hr>
                                <h3>Corriendo migraciones en cliente</h3>
                                <h4>Log: {{ artisan.tenancy_migrate.content }}</h4>
                                <span class="text-danger">{{ artisan.tenancy_migrate.error }}</span><br>
                            </div>

                            <div v-if="artisan.clear.status == 'success'">
                                <hr>
                                <h3>Eliminando Caché</h3>
                                <h4>Log: {{ artisan.clear.content }}</h4>
                                <span class="text-danger">{{ artisan.clear.error }}</span><br>
                            </div>

                            <div v-if="composer.install.status == 'success'">
                                <h3>Actualizando dependencias</h3>
                                <h4>Log:</h4>
                                <pre>{{ composer.install.content }}</pre>
                                <span class="text-danger">{{ composer.install.error }}</span><br>
                            </div>
                        </div>
                        <div v-else>
                            <hr>
                            <h3>El sistema está actualizado</h3>
                        </div>
                    </div>

                </div>
            </v-card-text>
        </v-card>
    </div>
</template>
<script>
import $ from 'jquery'
import { Errors } from 'vform';
export default {
    data() {
        return {
            headers: null,
            resource: 'soporte/auto-update',
            errors: new Errors(),
            form: new Form({
                events: [],
            }),
            loading_submit: false,
            version: '',
            content: {
                status: false,
            },
            branch: {
                name: '',
                percent: 1,
                error: '',
                status: '',
            },
            pull: {
                error: '',
                status: '',
                content: '',
                updated: '',
            },
            artisan: {
                error: '',
                status: '',
                migrate: {
                    error: '',
                    status: false,
                    content: '',
                },
                tenancy_migrate: {
                    error: '',
                    status: false,
                    content: '',
                },
                clear: {
                    error: '',
                    status: false,
                    content: '',
                }
            },
            composer: {
                install: {
                    error: '',
                    status: false,
                    content: '',
                },
                update: {
                    error: '',
                    status: false,
                    content: '',
                },
            }
        }
    },
    created() {
        this.getVersion()
    },
    methods: {
        async start() {
            // this.initContent()
            // this.content.status = true
            // this.content.step = 'updating'
            // await this.getBranch()
            this.form.clear()
            this.form.reset();
            this.form.events.push({
                name: 'iniciando',
                icon: 'mdi-git',
                loading: true,
                errors: null,
                status: true,
                'content': 'Obteniendo rama del repositorio',
            })
        },
        initContent() {
            this.content.status = false
            this.content.step = ''
            this.branch.name = ''
            this.branch.percent = 1
            this.branch.error = ''
            this.branch.status = false
            this.pull.error = ''
            this.pull.status = false
            this.pull.updated = false
            this.artisan.error = ''
            this.artisan.status = false
            this.artisan.content = ''
            this.artisan.migrate
            this.artisan.migrate.error = ''
            this.artisan.migrate.status = false
            this.artisan.migrate.content = ''
            this.artisan.tenancy_migrate.error = ''
            this.artisan.tenancy_migrate.status = false
            this.artisan.tenancy_migrate.content = ''
            this.artisan.clear.error = ''
            this.artisan.clear.status = false
            this.artisan.clear.content = ''
            this.composer.install.error = ''
            this.composer.install.status = false
            this.composer.install.content = ''
            this.composer.update.error = ''
            this.composer.update.status = false
            this.composer.update.content = ''
        },
        async getVersion() {
            try {
                let { data } = await this.form.get(`/${this.resource}/version`)
                if (data !== '') {
                    this.version = data
                }
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async getBranch() {
            this.branch.percent = 40
            try {
                let { data } = await this.form.get(`/${this.resource}/branch`)
                this.branch.percent = 70
                if (data !== '') {
                    this.branch.name = data
                    this.branch.percent = 100
                    this.execPull()
                }
            } catch (error) {
                this.branch.percent = 0
                this.branch.error = error.response.data.message
                this.branch.status = false
            }
        },
        async execPull() {
            try {
                let { data } = await this.form.get(`/${this.resource}/pull/${this.branch.name}`)
                if (data !== '') {
                    this.pull.content = data
                    this.pull.percent = 100
                    if (data.includes('Already up to date.') === true) {
                        this.loading_submit = false
                        this.pull.updated = true
                    } else {
                        this.execComposer()
                    }
                }
            } catch (error) {
                this.pull.percent = 0
                this.pull.error = error.response.data.message
                this.pull.status = false
            }
        },
        async execComposer() {
            try {
                let { data } = await this.form.get(`/${this.resource}/composer/install`)
                if (data !== '') {
                    this.composer.install.content = data
                    this.composer.install.percent = 100
                    if (response.status === 200) {
                        this.composer.install.status = 'success'
                        this.execArtisanMigrate()
                    }
                }
            } catch (error) {
                if (error.response.status !== 200) {
                    this.composer.install.percent = 0
                    this.composer.install.error = error.response.data.message
                    this.composer.install.status = 'false'
                } else {
                    console.log(error)
                }
            }
        },
        async execArtisanMigrate() {
            try {
                let { data } = await this.form.get(`/${this.resource}/artisan/migrate`)
                if (data !== '') {
                    this.artisan.migrate.content = data
                    this.artisan.migrate.percent = 100
                    if (response.status === 200) {
                        this.artisan.migrate.status = 'success'
                        this.execArtisanClear()
                    }
                }
            } catch (error) {
                if (error.response.status !== 200) {
                    this.artisan.migrate.percent = 0
                    this.artisan.migrate.error = error.response.data.message
                    this.artisan.migrate.status = 'false'
                } else {
                    console.log(error)
                }
            }
        },
        execArtisanMigrateTenant() {
            axios.get(`/${this.resource}/artisan/migrate/tenant`)
                .then(response => {
                    if (response.data !== '') {
                        this.artisan.tenancy_migrate.content = response.data
                        this.artisan.tenancy_migrate.percent = 100
                        if (response.status === 200) {
                            this.artisan.tenancy_migrate.status = 'success'
                            this.execArtisanClear()
                        }
                    }
                }).catch(error => {
                    this.artisan.tenancy_migrate.percent = 0
                    this.artisan.tenancy_migrate.error = error
                    this.artisan.tenancy_migrate.status = false
                    console.log(error)
                })
        },
        async execArtisanClear() {
            try {
                let { data } = await this.form.get(`/${this.resource}/artisan/clear`)
                if (data !== '') {
                    this.artisan.clear.content = data
                    this.artisan.clear.percent = 100
                    if (response.status === 200) {
                        this.artisan.clear.status = 'success'
                    }
                }
            } catch (error) {
                if (error.response.status !== 200) {
                    this.artisan.clear.percent = 0
                    this.artisan.clear.error = error.response.data.message
                    this.artisan.clear.status = 'false'
                } else {
                    console.log(error)
                }

            }
        }
    }
}
</script>
