import { z } from "zod";

// --- Réponse API: User ---
export const ApiUserSchema = z.object({
  id: z.number(),
  email: z.string().email(),
  firstName: z.string().nullable(),
  lastName: z.string().nullable(),
  createdAt: z.string(),
});

export type ApiUser = z.infer<typeof ApiUserSchema>;

export const UsersListResponseSchema = z.array(ApiUserSchema);

export type UsersListResponse = z.infer<typeof UsersListResponseSchema>;

export const CreateUserSchema = z.object({
  email: z.email(),
  password: z.string().min(8, "8 caractères minimum"),
  firstName: z.string().optional(),
  lastName: z.string().optional(),
});

export const UpdateUserSchema = z.object({
  email: z.email(),
  firstName: z.string().min(2),
  lastName: z.string().min(2),
});


export type CreateUserInput = z.infer<typeof CreateUserSchema>;
