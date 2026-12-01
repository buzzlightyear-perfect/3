class AlbumLagu {
    String judul;
    String artis;
    int tahunRilis;
    
    public AlbumLagu(String judul, String artis, int tahunRilis){
        this.judul = judul;
        this.artis = artis;
        this.tahunRilis = tahunRilis;
    }
    public String infoJudul(){
        return (judul);
    }

    public String infoArtis(){
        return (artis);
    }

    public int infoTahunRilis(){
        return(tahunRilis);
    }
    public static void main (String[] args){
        AlbumLagu album = new AlbumLagu("Code yang tak pernah berakhir", "rzk", 2026);
        System.out.println("judul album: " + album.infoJudul());
        System.out.println("artis: " + album.infoArtis());
        System.out.println("tahun: " + album.infoTahunRilis());
    }

}
