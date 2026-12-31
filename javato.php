<?php
import java.util.Scanner;

public class BinaryToDecimal {
    public static void main(String[] args) {
        Scanner s=new Scanner(System.in);
        System.out.println("Enter Your Binary:");
        int n=s.nextInt();
        Decimal(n);
    }
    public static void Decimal(int n){
       int k=1;             //1                  || 2           ||4           ||8            ||o<0=false
       int sum=0;           //0                  || 1           ||1           ||5
       while (n>0) {       //1101>0=true         || 110>0=true  ||11<0=true   ||1<0=true
        int digit=n%10;    //1101%10=1           || 110%10=0    ||11%10=1     ||1%10=1
        sum=(digit*k)+sum;//1*1+0=1              ||sum=0*2+1=1  ||sum=1*4+1=5 ||sum=1*8+5=13
        n=n/10;           //n=1101/10=110        || n=110/10=11 ||n=11/10=1   ||n=1/10=0
        k=k*2;            //k=1*2=2              || k=2*2=4     ||k=4*2=8     || k=8*2=16
       }
       System.out.println(sum); 
    }
    
}

// import java.util.Scanner;

// class BinaryToDecimal{
//     public static void main(String[] args) {
//         Scanner s=new Scanner(System.in);
//         int n=s.nextInt();
//         rev_num(n);
//     }
//     public static void rev_num(int n){
//         int rev=0;
//         while(n>0){
//             rev=rev*10+n%10;
//             n=n/10;
//         }
//         System.out.println(rev);
//     }
// }
?>
