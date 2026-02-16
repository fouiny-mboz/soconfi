import { createRouter, createWebHistory } from "vue-router";
import UsersPage from "@/pages/users/UsersPage.vue";
import LoginPage from "@/pages/loginPage.vue";

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: "/login", name: "login", component: LoginPage },
    { path: "/users", name: "users", component: UsersPage },
    { path: "/", redirect: "/login" },
  ],
});
