import { reactive } from 'vue';

export const globalStore = reactive({
    isLoggedIn: false,
    user: {'ime': 'undefined'}
})