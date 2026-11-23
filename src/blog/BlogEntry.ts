export class BlogEntry {
    id: number;
    title: string;
    content: string;
    postedAt: string;

    constructor(id: number, title: string, content: string, postedAt: string) {
        this.id = id;
        this.title = title;
        this.content = content;
        this.postedAt = postedAt;
    }
}
