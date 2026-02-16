import { http } from "@/services/http";

export type LoginInput = {
  email: string;
  password: string;
};

export type LoginResponse = {
  token: string;
};

export const authApi = {
  async login(payload: LoginInput): Promise<string> {
    const res = await http.post<LoginResponse>("/login", payload);
    return res.data.token;
  },
};
