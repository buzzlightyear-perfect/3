import java.awt.Color;

public class KucingEncapsulated {
    private String nama;
    private Color warnaBulu;
    private int usia;
    private double bb;
    private boolean statusJinak;
    private String majikan;

    public String getNama() {
        return nama;
    }

    public void setNama(String nama) {
        this.nama = nama;
    }

    public Color getWarnaBulu() {
        return warnaBulu;
    }

    public void setWarnaBulu(Color warnaBulu) {
        this.warnaBulu = warnaBulu;
    }

    public int getUsia() {
        return usia;
    }

    public void setUsia(int usia) {
        this.usia = usia;
    }

    public double getBb() {
        return bb;
    }

    public void setBb(double bb) {
        this.bb = bb;
    }

    public boolean isStatusJinak() {
        return statusJinak;
    }

    public String getMajikan() {
        return majikan;
    }

    public void cetakInformasi() {
        System.out.println("Kucing bernama : " + nama);
        System.out.println("Warna Bulu : " + warnaBulu);
        System.out.println("Usia : " + usia);
        System.out.println("Berat Badan : " + bb);
        System.out.println("Jinak ? " + apakahJinak());
        System.out.println("Diadopsi oleh : " + majikan);
    }

    public void diadopsi(String m) {
        majikan = m;
        statusJinak = true;
    }

    public boolean apakahJinak() {
        return statusJinak;
    }

    public void dilepas(String l) {
        majikan = l;
        statusJinak = false;
    }
}
