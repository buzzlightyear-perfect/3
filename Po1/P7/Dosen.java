public class Dosen {
  String nidn;
  String nama;
  String bidangKeahlian;

  void setData(String nidn, String nama, String bidangKeahlian) {
    this.nidn = nidn;
    this.nama = nama;
    this.bidangKeahlian = bidangKeahlian;
  }

  void cetakInfoDosen() {
    System.out.println("NIDN : " + this.nidn);
    System.out.println("Nama Dosen : " + this.nama);
    System.out.println("Bidang Keahlian : " + this.bidangKeahlian);
  }
}
