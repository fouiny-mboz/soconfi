import type { ApiUser } from "@/schemas/user.schema";
import type { UserRow } from "@/components/users/UsersTable.vue";

export const userMapper = {
  toRow(user: ApiUser): UserRow {
    return {
      id: user.id,
      email: user.email,
      firstName: user.firstName,
      lastName: user.lastName,
      roles: ["ROLE_USER"],
    };
  },

  toRows(users: ApiUser[]): UserRow[] {
    return users.map(this.toRow);
  },
};
