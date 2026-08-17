package com.electricity;

import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.*;
import java.io.*;
import java.util.Locale;

@WebServlet("/calculate")
public class ElectricityBillServlet extends HttpServlet {
  protected void doPost(HttpServletRequest req, HttpServletResponse res) throws IOException {
    res.setContentType("text/html;charset=UTF-8");
    String name=req.getParameter("customerName"), number=req.getParameter("consumerNumber"), text=req.getParameter("units");
    double units;
    try { units=Double.parseDouble(text); } catch(Exception e) { error(res,"Please enter valid units."); return; }
    if(name==null||name.isBlank()||number==null||number.isBlank()||units<0) { error(res,"Please enter valid customer details and non-negative units."); return; }

    double first=Math.min(units,50)*3.50;
    double second=Math.max(0,Math.min(units-50,100))*4.00;
    double third=Math.max(0,Math.min(units-150,100))*5.20;
    double fourth=Math.max(0,units-250)*6.50;
    double total=first+second+third+fourth;

    PrintWriter out=res.getWriter();
    out.println("<!doctype html><html><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Bill Result</title><link rel='stylesheet' href='style.css'></head><body><main class='page'><section class='card'><div class='brand'>⚡</div><h1>Electricity Bill</h1><p class='subtitle'>Calculation completed successfully</p>");
    out.printf(Locale.US,"<div class='info'><div><span>Customer</span><b>%s</b></div><div><span>Consumer No.</span><b>%s</b></div><div><span>Units</span><b>%.2f</b></div></div><h2>Bill Breakdown</h2><div class='breakdown'><div><span>First 50 × ₹3.50</span><b>₹%.2f</b></div><div><span>Next 100 × ₹4.00</span><b>₹%.2f</b></div><div><span>Next 100 × ₹5.20</span><b>₹%.2f</b></div><div><span>Above 250 × ₹6.50</span><b>₹%.2f</b></div></div><div class='total'><span>Total Bill</span><b>₹%.2f</b></div><a class='button secondary' href='index.html'>Calculate Another Bill</a></section></main></body></html>", esc(name),esc(number),units,first,second,third,fourth,total);
  }
  private void error(HttpServletResponse res,String msg)throws IOException{
    PrintWriter o=res.getWriter(); o.println("<!doctype html><html><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Error</title><link rel='stylesheet' href='style.css'></head><body><main class='page'><section class='card'><div class='brand'>⚠️</div><h1>Invalid Input</h1><p class='error'>"+esc(msg)+"</p><a class='button' href='index.html'>Go Back</a></section></main></body></html>");
  }
  private String esc(String s){return s==null?"":s.replace("&","&amp;").replace("<","&lt;").replace(">","&gt;").replace(""","&quot;").replace("'","&#39;");}
}