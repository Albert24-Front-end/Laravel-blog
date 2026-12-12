export default interface Post {
    id: number;
    user_id: number | null;
    user: {
        id: number;
        name: string;
        email: string;
        created_at: string | null;
        updated_at: string | null;
    } | null;
    message: string;
    created_at: string | null;
    updated_at: string | null;
}
