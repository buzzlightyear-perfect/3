public class PersegiPanjang {
    double panjang;
    double lebar;

    void setDimensi(double panjang, double lebar) {
        this.panjang = panjang;
        this.lebar = lebar;
    }

    double hitungLuas() {
        return this.panjang * this.lebar;
    }

    double hitungKeliling() {
        return 2 * (this.panjang + this.lebar);
    }
}
