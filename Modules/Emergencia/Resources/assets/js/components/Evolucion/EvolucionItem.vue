<template>
    <div>

        <v-card>
            <v-tabs dense
                v-model="tab"
                centered
                icons-and-text
                show-arrows
            >
                <!-- <v-tabs-slider></v-tabs-slider> -->

                <v-tab 
                    v-for="(button, key) in buttons"
                    :key="key"
                    :href="`#tab-${button.value}`"
                >
                    {{ button.text }}
                    <v-icon>{{ button.icon }}</v-icon>
                </v-tab>
            </v-tabs>

            <v-tabs-items v-model="tab"
                touchless
            >
                <v-tab-item
                    v-for="(button, key) in buttons"
                    :key="key"
                    :value="'tab-' + button.value"
                >
                    <v-card flat>
                        <v-card-text>{{ text }}</v-card-text>
                    </v-card>
                </v-tab-item>
            </v-tabs-items>
        </v-card>

        <!-- <v-bottom-navigation v-model="value" color="primary">
            <v-btn v-for="(button, key) in buttons" :key="key">
                <span>{{ button.text }}</span>
                <v-icon>{{ button.icon }}</v-icon>
            </v-btn>
        </v-bottom-navigation> -->
    </div>
</template>

<script>
export default {
    data() {
        return {

            tab: null,
            text: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
      

            value: 1,

            buttons: [
                {
                    icon: 'mdi-information',
                    value: 'atencion',
                    text: 'Atencion'
                },
                {
                    icon: 'mdi-emoticon-sick-outline',
                    value: 'diagnostico',
                    text: 'Diagnostico'
                },
                {
                    icon: 'mdi-prescription',
                    value: 'prescripcion',
                    text: 'Prescripcion'
                },
                {
                    icon: 'mdi-food',
                    value: 'dieta',
                    text: 'Dieta'
                },
                {
                    icon: 'mdi-pill',
                    value: 'farmacia',
                    text: 'Farmacia'
                },
                {
                    icon: 'mdi-water',
                    value: 'ayudadx',
                    text: 'Ayuda DX'
                },
                {
                    icon: 'mdi-handshake',
                    value: 'Interconsulta',
                    text: 'Interconsulta'
                },
            ],
        }
    },

    methods: {
        open() {

        },

        close() {

        }
    }
}
</script>

<style>

</style>