public class StudentRecordThis {
  private String name;
  private String address;
  private int age;
  private double mathGrade;
  private double englishGrade;
  private double scienceGrade;
  private double average;
  private static int studentCount;

  public StudentRecordThis() {
    studentCount++;
  }

  public String getName() {
    return this.name;
  }

  public void setName(String name) {
    this.name = name;
  }

  public String getAddress() {
    return this.address;
  }

  public void setAddress(String address) {
    this.address = address;
  }

  public int getAge() {
    return this.age;
  }

  public void setAge(int age) {
    this.age = age;
  }

  public double getMathGrade() {
    return this.mathGrade;
  }

  public void setMathGrade(double mathGrade) {
    this.mathGrade = mathGrade;
  }

  public double getEnglishGrade() {
    return this.englishGrade;
  }

  public void setEnglishGrade(double englishGrade) {
    this.englishGrade = englishGrade;
  }

  public double getScienceGrade() {
    return this.scienceGrade;
  }

  public void setScienceGrade(double scienceGrade) {
    this.scienceGrade = scienceGrade;
  }

  public double getAverage() {
    this.average = (this.mathGrade + this.englishGrade + this.scienceGrade) / 3;
    return this.average;
  }

  public static int getStudentCount() {
    return studentCount;
  }
}
