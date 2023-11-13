<template>
    <v-menu
        v-model="menu"
        :nudge-width="200"
        offset-x
        open-on-hover
    >
        <template v-slot:activator="{ on, attrs }">
            <v-btn
                color="info"
                dark
                v-bind="attrs"
                v-on="on"
                x-small
                class="ml-3"
                outlined
            >
                {{ title }}
            </v-btn>
        </template>

        <v-card>
            <v-card-subtitle class="d-flex py-2">
                <b>{{ title }}</b>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <ul style="list-style-type: none; margin: 0">
                    <li v-for="(item, key) in items" :key="key">
                        {{ item.value }}: {{ item.text }}
                    </li>
                </ul>
            </v-card-text>
        </v-card>
    </v-menu>
</template>

<script>
export default {
    data() {
        return {
            fav: true,
            menu: false,
            message: false,
            hints: true,
            title: 'Leyenda',

            items: [
                { value: 'L', text: 'Longitud' },
                { value: 'T', text: 'Transversal' },
                { value: 'C', text: 'Cefálica' },
                { value: 'P', text: 'Pélvica' },
                { value: 'D', text: 'Derecho' },
                { value: 'I', text: 'Izquierda' },
                { value: 'SM', text: 'Sin Movimiento' },
                { value: 'SE', text: 'Sin Edema' },
                { value: 'NA', text: 'No Aplica' },
                { value: 'NSH', text: 'No Se Hizo' },
                { value: 'F', text: '....' },
            ]
        }
    }
}
</script>

<style>

</style>